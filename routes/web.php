<?php

use App\Livewire\Admin\Pages;
use App\Livewire\Admin\Posts\Edit as PostEdit;
use App\Livewire\Admin\Posts\Index as PostIndex;
use App\Livewire\Admin\Projects\Edit as ProjectEdit;
use App\Livewire\Admin\Projects\Index as ProjectIndex;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/work', 'pages::projects')->name('projects');
Route::livewire('/writing', 'pages::writing')->name('writing');
Route::livewire('/writing/{post}', 'pages::post')->name('post');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('admin/writing', PostIndex::class)->name('admin.posts');
    Route::livewire('admin/writing/new', PostEdit::class)->name('admin.posts.create');
    Route::livewire('admin/writing/{post}', PostEdit::class)->name('admin.posts.edit');

    Route::livewire('admin/work', ProjectIndex::class)->name('admin.projects');
    Route::livewire('admin/work/new', ProjectEdit::class)->name('admin.projects.create');
    Route::livewire('admin/work/{project}', ProjectEdit::class)->name('admin.projects.edit');

    Route::livewire('admin/pages', Pages::class)->name('admin.pages');
});

require __DIR__.'/settings.php';
