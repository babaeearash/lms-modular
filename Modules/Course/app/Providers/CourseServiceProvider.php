<?php

namespace Modules\Course\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Modules\Course\app\Livewire\CourseBuilder\CourseDetail;
use Modules\Course\app\Livewire\CourseBuilder\Lesson\CreateLesson;
use Modules\Course\app\Livewire\CourseBuilder\Lesson\EditLesson;
use Modules\Course\app\Livewire\CourseBuilder\Lesson\LessonManager;
use Modules\Course\app\Livewire\CourseBuilder\Season\CreateSeason;
use Modules\Course\app\Livewire\CourseBuilder\Season\SeasonManager;
use Modules\Course\app\Livewire\CourseContent\CourseContentManager;
use Modules\Course\app\Livewire\CoursesList;
use Modules\Course\app\Livewire\CreateCourse;
use Nwidart\Modules\Traits\PathNamespace;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CourseServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Course';

    protected string $nameLower = 'course';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        $this->registerCommands();
        $this->registerCommandSchedules();
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();
        $this->loadMigrationsFrom(module_path($this->name, 'database/migrations'));
        Livewire::component('Course::CoursesList',CoursesList::class);
        Livewire::component('Course::CreateCourse',CreateCourse::class);
        Livewire::component('Course::CourseBuilder.CourseDetail',CourseDetail::class);
        Livewire::component('Course::CourseBuilder.Lesson.CreateLesson',CreateLesson::class);
        Livewire::component('Course::CourseBuilder.Lesson.EditLesson',EditLesson::class);
        Livewire::component('Course::CourseBuilder.Lesson.LessonManager',LessonManager::class);
        Livewire::component('Course::CourseBuilder.Season.CreateSeason',CreateSeason::class);
        Livewire::component('Course::CourseBuilder.Season.SeasonManager',SeasonManager::class);
        Livewire::component('Course::CourseContent.CourseContentManager',CourseContentManager::class);
    }

    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
    }

    /**
     * Register commands in the format of Command::class
     */
    protected function registerCommands(): void
    {
        // $this->commands([]);
    }

    /**
     * Register command Schedules.
     */
    protected function registerCommandSchedules(): void
    {
        // $this->app->booted(function () {
        //     $schedule = $this->app->make(Schedule::class);
        //     $schedule->command('inspire')->hourly();
        // });
    }

    /**
     * Register translations.
     */
    public function registerTranslations(): void
    {
        $langPath = resource_path('lang/modules/'.$this->nameLower);

        if (is_dir($langPath)) {
            $this->loadTranslationsFrom($langPath, $this->nameLower);
            $this->loadJsonTranslationsFrom($langPath);
        } else {
            $this->loadTranslationsFrom(module_path($this->name, 'lang'), $this->nameLower);
            $this->loadJsonTranslationsFrom(module_path($this->name, 'lang'));
        }
    }

    /**
     * Register config.
     */
    protected function registerConfig(): void
    {
        $relativeConfigPath = config('modules.paths.generator.config.path');
        $configPath = module_path($this->name, $relativeConfigPath);

        if (is_dir($configPath)) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($configPath));

            foreach ($iterator as $file) {
                if ($file->isFile() && $file->getExtension() === 'php') {
                    $relativePath = str_replace($configPath . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    $configKey = $this->nameLower . '.' . str_replace([DIRECTORY_SEPARATOR, '.php'], ['.', ''], $relativePath);
                    $key = ($relativePath === 'config.php') ? $this->nameLower : $configKey;

                    $this->publishes([$file->getPathname() => config_path($relativePath)], 'config');
                    $this->mergeConfigFrom($file->getPathname(), $key);
                }
            }
        }
    }

    /**
     * Register views.
     */
    public function registerViews(): void
    {
        $viewPath = resource_path('views/modules/'.$this->nameLower);
        $sourcePath = module_path($this->name, 'resources/views');

        $this->publishes([$sourcePath => $viewPath], ['views', $this->nameLower.'-module-views']);

        $this->loadViewsFrom(array_merge($this->getPublishableViewPaths(), [$sourcePath]), $this->nameLower);

        $componentNamespace = $this->module_namespace($this->name, $this->app_path(config('modules.paths.generator.component-class.path')));
        Blade::componentNamespace($componentNamespace, $this->nameLower);
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }

    private function getPublishableViewPaths(): array
    {
        $paths = [];
        foreach (config('view.paths') as $path) {
            if (is_dir($path.'/modules/'.$this->nameLower)) {
                $paths[] = $path.'/modules/'.$this->nameLower;
            }
        }

        return $paths;
    }
}
