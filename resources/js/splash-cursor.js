/**
 * Splash cursor — a small stable-fluids simulation, the same technique React
 * Bits' SplashCursor uses. Ported from the design handoff to a plain ES module.
 *
 * The dye colour is read from the `--splash` custom property on the host, so it
 * follows the theme without the simulation being torn down and rebuilt.
 */

const CFG = {
    SIM: 128,
    DYE: 1024,
    DENS: 3.5,
    VEL: 2,
    PRESSURE: 0.1,
    ITER: 20,
    CURL: 3,
    RADIUS: 0.2,
    FORCE: 6000,
};

const VS =
    '#version 300 es\nprecision highp float;\nin vec2 aPos;uniform vec2 texelSize;out vec2 vUv;out vec2 vL;out vec2 vR;out vec2 vT;out vec2 vB;\nvoid main(){vUv=aPos*.5+.5;vL=vUv-vec2(texelSize.x,0.);vR=vUv+vec2(texelSize.x,0.);vT=vUv+vec2(0.,texelSize.y);vB=vUv-vec2(0.,texelSize.y);gl_Position=vec4(aPos,0.,1.);}';

const FH =
    '#version 300 es\nprecision highp float;precision highp sampler2D;\nin vec2 vUv;in vec2 vL;in vec2 vR;in vec2 vT;in vec2 vB;out vec4 o;\n';

const FS = {
    splat: 'uniform sampler2D uTarget;uniform float aspectRatio;uniform vec3 color;uniform vec2 point;uniform float radius;\nvoid main(){vec2 p=vUv-point;p.x*=aspectRatio;vec3 s=exp(-dot(p,p)/radius)*color;o=vec4(texture(uTarget,vUv).xyz+s,1.);}',
    advect: 'uniform sampler2D uVelocity;uniform sampler2D uSource;uniform float dt;uniform float dissipation;\nvoid main(){vec2 c=vUv-dt*texture(uVelocity,vUv).xy*vec2(vR.x-vUv.x,vT.y-vUv.y);o=texture(uSource,c)/(1.+dissipation*dt);}',
    div: 'uniform sampler2D uVelocity;\nvoid main(){float L=texture(uVelocity,vL).x;float R=texture(uVelocity,vR).x;float T=texture(uVelocity,vT).y;float B=texture(uVelocity,vB).y;vec2 C=texture(uVelocity,vUv).xy;if(vL.x<0.)L=-C.x;if(vR.x>1.)R=-C.x;if(vT.y>1.)T=-C.y;if(vB.y<0.)B=-C.y;o=vec4(.5*(R-L+T-B),0.,0.,1.);}',
    curl: 'uniform sampler2D uVelocity;\nvoid main(){float L=texture(uVelocity,vL).y;float R=texture(uVelocity,vR).y;float T=texture(uVelocity,vT).x;float B=texture(uVelocity,vB).x;o=vec4(.5*(R-L-T+B),0.,0.,1.);}',
    vort: 'uniform sampler2D uVelocity;uniform sampler2D uCurl;uniform float curl;uniform float dt;\nvoid main(){float L=texture(uCurl,vL).x;float R=texture(uCurl,vR).x;float T=texture(uCurl,vT).x;float B=texture(uCurl,vB).x;float C=texture(uCurl,vUv).x;vec2 f=.5*vec2(abs(T)-abs(B),abs(R)-abs(L));f/=length(f)+.0001;f*=curl*C;f.y*=-1.;vec2 v=texture(uVelocity,vUv).xy+f*dt;o=vec4(clamp(v,-1000.,1000.),0.,1.);}',
    press: 'uniform sampler2D uPressure;uniform sampler2D uDivergence;\nvoid main(){float L=texture(uPressure,vL).x;float R=texture(uPressure,vR).x;float T=texture(uPressure,vT).x;float B=texture(uPressure,vB).x;float d=texture(uDivergence,vUv).x;o=vec4((L+R+B+T-d)*.25,0.,0.,1.);}',
    grad: 'uniform sampler2D uPressure;uniform sampler2D uVelocity;\nvoid main(){float L=texture(uPressure,vL).x;float R=texture(uPressure,vR).x;float T=texture(uPressure,vT).x;float B=texture(uPressure,vB).x;vec2 v=texture(uVelocity,vUv).xy-vec2(R-L,T-B);o=vec4(v,0.,1.);}',
    clear: 'uniform sampler2D uTexture;uniform float value;\nvoid main(){o=value*texture(uTexture,vUv);}',
    show: 'uniform sampler2D uTexture;\nvoid main(){vec3 c=min(texture(uTexture,vUv).rgb,vec3(1.));float a=max(c.r,max(c.g,c.b));o=vec4(c,a);}',
};

/**
 * Pointer-driven fluid is decoration, and on touch-only devices it fights with
 * scrolling, so it is skipped rather than degraded.
 */
export function splashCursorSupported() {
    if (typeof window === 'undefined' || !window.matchMedia) {
        return false;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return false;
    }

    return window.matchMedia('(hover: hover) and (pointer: fine)').matches;
}

function hexToRgb(value) {
    const n = parseInt(String(value).trim().replace('#', '').slice(0, 6), 16);

    if (Number.isNaN(n)) {
        return [0.7, 0.07, 0.23];
    }

    return [((n >> 16) & 255) / 255, ((n >> 8) & 255) / 255, (n & 255) / 255];
}

/**
 * @returns {(() => void)|null} a teardown function, or null when unsupported.
 */
export function createSplashCursor(host, canvas) {
    if (!host || !canvas || !splashCursorSupported()) {
        return null;
    }

    const gl = canvas.getContext('webgl2', {
        alpha: true,
        premultipliedAlpha: true,
        antialias: false,
        depth: false,
        stencil: false,
    });

    if (!gl || !gl.getExtension('EXT_color_buffer_float')) {
        return null;
    }

    const compile = (type, source) => {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);

        return shader;
    };

    const vs = compile(gl.VERTEX_SHADER, VS);
    const P = {};

    for (const key in FS) {
        const program = gl.createProgram();
        gl.attachShader(program, vs);
        gl.attachShader(program, compile(gl.FRAGMENT_SHADER, FH + FS[key]));
        gl.bindAttribLocation(program, 0, 'aPos');
        gl.linkProgram(program);

        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
            return null;
        }

        const uniforms = {};
        const count = gl.getProgramParameter(program, gl.ACTIVE_UNIFORMS);

        for (let i = 0; i < count; i++) {
            const name = gl.getActiveUniform(program, i).name;
            uniforms[name] = gl.getUniformLocation(program, name);
        }

        P[key] = { p: program, u: uniforms };
    }

    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, -1, 1, 1, 1, 1, -1]), gl.STATIC_DRAW);
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, new Uint16Array([0, 1, 2, 0, 2, 3]), gl.STATIC_DRAW);
    gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);
    gl.enableVertexAttribArray(0);
    gl.clearColor(0, 0, 0, 0);

    const blit = (target) => {
        if (target) {
            gl.viewport(0, 0, target.w, target.h);
            gl.bindFramebuffer(gl.FRAMEBUFFER, target.fb);
        } else {
            gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
            gl.bindFramebuffer(gl.FRAMEBUFFER, null);
        }

        gl.drawElements(gl.TRIANGLES, 6, gl.UNSIGNED_SHORT, 0);
    };

    const fbo = (w, h) => {
        gl.activeTexture(gl.TEXTURE0);
        const tex = gl.createTexture();
        gl.bindTexture(gl.TEXTURE_2D, tex);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA16F, w, h, 0, gl.RGBA, gl.HALF_FLOAT, null);

        const fb = gl.createFramebuffer();
        gl.bindFramebuffer(gl.FRAMEBUFFER, fb);
        gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT0, gl.TEXTURE_2D, tex, 0);
        gl.viewport(0, 0, w, h);
        gl.clear(gl.COLOR_BUFFER_BIT);

        return {
            tex,
            fb,
            w,
            h,
            attach(i) {
                gl.activeTexture(gl.TEXTURE0 + i);
                gl.bindTexture(gl.TEXTURE_2D, tex);

                return i;
            },
        };
    };

    const dbl = (w, h) => {
        let a = fbo(w, h);
        let b = fbo(w, h);

        return {
            w,
            h,
            tx: 1 / w,
            ty: 1 / h,
            get read() {
                return a;
            },
            get write() {
                return b;
            },
            swap() {
                const t = a;
                a = b;
                b = t;
            },
        };
    };

    const res = (r) => {
        const W = gl.drawingBufferWidth;
        const H = gl.drawingBufferHeight;
        let aspect = W / H;

        if (aspect < 1) {
            aspect = 1 / aspect;
        }

        const min = Math.round(r);
        const max = Math.round(r * aspect);

        return W > H ? { w: max, h: min } : { w: min, h: max };
    };

    let vel, dye, div, crl, prs;

    const initFB = () => {
        const s = res(CFG.SIM);
        const d = res(CFG.DYE);
        vel = dbl(s.w, s.h);
        dye = dbl(d.w, d.h);
        div = fbo(s.w, s.h);
        crl = fbo(s.w, s.h);
        prs = dbl(s.w, s.h);
    };

    const resize = () => {
        const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
        const w = Math.max(1, Math.floor(canvas.clientWidth * dpr));
        const h = Math.max(1, Math.floor(canvas.clientHeight * dpr));

        if (canvas.width !== w || canvas.height !== h) {
            canvas.width = w;
            canvas.height = h;

            return true;
        }

        return false;
    };

    resize();
    initFB();

    const accent = () => hexToRgb(getComputedStyle(host).getPropertyValue('--splash') || '#b3123b');

    const pick = () => {
        const base = accent();
        const k = 0.75 + Math.random() * 0.5;

        return [base[0] * k * 0.15, base[1] * k * 0.15, base[2] * k * 0.15];
    };

    const splat = (x, y, dx, dy, color) => {
        const p = P.splat;
        gl.useProgram(p.p);

        const aspect = canvas.width / canvas.height;
        let radius = CFG.RADIUS / 100;

        if (aspect > 1) {
            radius *= aspect;
        }

        gl.uniform1f(p.u.aspectRatio, aspect);
        gl.uniform2f(p.u.point, x, y);
        gl.uniform1f(p.u.radius, radius);

        gl.uniform1i(p.u.uTarget, vel.read.attach(0));
        gl.uniform3f(p.u.color, dx, dy, 0);
        blit(vel.write);
        vel.swap();

        gl.uniform1i(p.u.uTarget, dye.read.attach(0));
        gl.uniform3f(p.u.color, color[0], color[1], color[2]);
        blit(dye.write);
        dye.swap();
    };

    const step = (dt) => {
        gl.disable(gl.BLEND);

        let p = P.curl;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1i(p.u.uVelocity, vel.read.attach(0));
        blit(crl);

        p = P.vort;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1i(p.u.uVelocity, vel.read.attach(0));
        gl.uniform1i(p.u.uCurl, crl.attach(1));
        gl.uniform1f(p.u.curl, CFG.CURL);
        gl.uniform1f(p.u.dt, dt);
        blit(vel.write);
        vel.swap();

        p = P.div;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1i(p.u.uVelocity, vel.read.attach(0));
        blit(div);

        p = P.clear;
        gl.useProgram(p.p);
        gl.uniform1i(p.u.uTexture, prs.read.attach(0));
        gl.uniform1f(p.u.value, CFG.PRESSURE);
        blit(prs.write);
        prs.swap();

        p = P.press;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1i(p.u.uDivergence, div.attach(0));

        for (let i = 0; i < CFG.ITER; i++) {
            gl.uniform1i(p.u.uPressure, prs.read.attach(1));
            blit(prs.write);
            prs.swap();
        }

        p = P.grad;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1i(p.u.uPressure, prs.read.attach(0));
        gl.uniform1i(p.u.uVelocity, vel.read.attach(1));
        blit(vel.write);
        vel.swap();

        p = P.advect;
        gl.useProgram(p.p);
        gl.uniform2f(p.u.texelSize, vel.tx, vel.ty);
        gl.uniform1f(p.u.dt, dt);

        const vi = vel.read.attach(0);
        gl.uniform1i(p.u.uVelocity, vi);
        gl.uniform1i(p.u.uSource, vi);
        gl.uniform1f(p.u.dissipation, CFG.VEL);
        blit(vel.write);
        vel.swap();

        gl.uniform1i(p.u.uVelocity, vel.read.attach(0));
        gl.uniform1i(p.u.uSource, dye.read.attach(1));
        gl.uniform1f(p.u.dissipation, CFG.DENS);
        blit(dye.write);
        dye.swap();
    };

    const render = () => {
        gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);
        gl.enable(gl.BLEND);

        const p = P.show;
        gl.useProgram(p.p);
        gl.uniform1i(p.u.uTexture, dye.read.attach(0));
        blit(null);

        gl.disable(gl.BLEND);
    };

    const ptr = { x: 0, y: 0, dx: 0, dy: 0, moved: false, init: false, color: pick(), ct: 0 };
    let last = -1e9;
    let prev = performance.now();
    let raf = 0;

    const pos = (event) => {
        const rect = canvas.getBoundingClientRect();

        return [(event.clientX - rect.left) / rect.width, 1 - (event.clientY - rect.top) / rect.height];
    };

    const onMove = (event) => {
        const q = pos(event);

        if (!ptr.init) {
            ptr.x = q[0];
            ptr.y = q[1];
            ptr.init = true;
        }

        const aspect = canvas.width / canvas.height;
        let dx = q[0] - ptr.x;
        let dy = q[1] - ptr.y;

        if (aspect < 1) {
            dx *= aspect;
        }

        if (aspect > 1) {
            dy /= aspect;
        }

        ptr.x = q[0];
        ptr.y = q[1];
        ptr.dx = dx;
        ptr.dy = dy;
        ptr.moved = dx !== 0 || dy !== 0;
        last = performance.now();
    };

    const onDown = (event) => {
        const q = pos(event);
        const c = pick();

        splat(q[0], q[1], 10 * (Math.random() - 0.5), 30 * (Math.random() - 0.5), [c[0] * 10, c[1] * 10, c[2] * 10]);
        last = performance.now();
    };

    const onLeave = () => {
        ptr.init = false;
    };

    host.addEventListener('pointermove', onMove, { passive: true });
    host.addEventListener('pointerdown', onDown, { passive: true });
    host.addEventListener('pointerleave', onLeave, { passive: true });

    const loop = () => {
        raf = requestAnimationFrame(loop);

        const now = performance.now();
        const dt = Math.min((now - prev) / 1000, 0.016666);
        prev = now;

        if (resize()) {
            initFB();
        }

        // Idle: the dye has faded out, so there is nothing left to simulate.
        if (now - last > 6000) {
            return;
        }

        if (ptr.moved) {
            ptr.moved = false;

            if (now - ptr.ct > 120) {
                ptr.color = pick();
                ptr.ct = now;
            }

            splat(ptr.x, ptr.y, ptr.dx * CFG.FORCE, ptr.dy * CFG.FORCE, ptr.color);
        }

        step(dt);
        render();
    };

    raf = requestAnimationFrame(loop);

    return () => {
        cancelAnimationFrame(raf);
        host.removeEventListener('pointermove', onMove);
        host.removeEventListener('pointerdown', onDown);
        host.removeEventListener('pointerleave', onLeave);
    };
}
