<?php
declare(strict_types=1);

namespace RedSky\View\Foundation;

use RedSky\View\Rendering\Finder;
use RedSky\View\Rendering\Renderer;

class View
{
    /**
     * Render a view.
     */
    public static function make(
        string $view,
        array $data = [],
        bool $applyLayout = true,
        ?string $layout = null,
        array $layoutData = [],
        array $scripts = [],
        array $styles = [],
        ?string $title = null
    ): string {

        $finder = new Finder(
            ViewManager::path()
        );

        $file = $finder->find($view);

        $renderer = new Renderer();

        return $renderer->render(
            $file,
            [
                'viewData'   => $data,
                'layout'     => $layout,
                'layoutData' => $layoutData,
                'scripts'    => $scripts,
                'styles'     => $styles,
                'title'      => $title,
            ],
            $applyLayout
        );
    }


    /**
     * Render a partial view without applying layouts.
     *
     * @param string $view Partial view name.
     * @param array $data Data available to the partial.
     *
     * @return string Rendered HTML.
     */
    public static function partial(
        string $view,
        array $data = []
    ): string {

        return self::make(
            view: $view,
            data: $data,
            applyLayout: false
        );
    }


    /**
     * Render a ViewBuilder instance.
     */
    public static function renderBuilder(
        ViewBuilder $builder
    ): string {

        return self::make(
            $builder->view(),
            $builder->data(),
            $builder->shouldApplyLayout(),
            $builder->getLayout(),
            $builder->getLayoutData(),
            $builder->getScripts(),
            $builder->getStyles(),
            $builder->getTitle()
        );
    }
}
