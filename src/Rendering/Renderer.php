<?php
declare(strict_types=1);

namespace RedSky\View\Rendering;

use RedSky\View\Foundation\ViewManager;

class Renderer
{
    /**
     * Render a view file.
     *
     * Supports two layout levels:
     *
     * 1. Explicit layout: application/page layout.
     * 2. Default layout: root document layout.
     */
    public function render(
        string $file,
        array $data = [],
        bool $applyLayout = true
    ): string {

        $content = $this->renderFile(
            $file,
            $data['viewData'] ?? []
        );

        if (! $applyLayout) {
            return $content;
        }

        $explicitLayout = $data['layout'] ?? null;
        $rootLayout = ViewManager::layout();

        /*
         * First level:
         * Apply the explicitly selected layout.
         */
        if (! empty($explicitLayout)) {
            $content = $this->renderLayout(
                $explicitLayout,
                $content,
                $data
            );
        }

        /*
         * Second level:
         * Apply the default root layout.
         *
         * Avoid rendering the same layout twice.
         */
        if (
            ! empty($rootLayout)
            && $rootLayout !== $explicitLayout
        ) {
            $content = $this->renderLayout(
                $rootLayout,
                $content,
                $data
            );
        }

        return $content;
    }


    /**
     * Render a layout around existing content.
     */
    protected function renderLayout(
        string $layout,
        string $content,
        array $data
    ): string {

        $finder = new Finder(
            ViewManager::path()
        );

        $layoutFile = $finder->find(
            $layout
        );

        $layoutData = array_merge(
            $data['layoutData'] ?? [],
            [
                'content' => $content,
                'title'   => $data['title'] ?? null,
                'scripts' => $data['scripts'] ?? [],
                'styles'  => $data['styles'] ?? [],
            ]
        );

        return $this->renderFile(
            $layoutFile,
            $layoutData
        );
    }


    /**
     * Render a PHP file.
     */
    protected function renderFile(
        string $file,
        array $data = []
    ): string {

        if (! empty($data)) {
            extract(
                $data,
                EXTR_SKIP
            );
        }

        ob_start();

        include $file;

        return ob_get_clean();
    }
}
