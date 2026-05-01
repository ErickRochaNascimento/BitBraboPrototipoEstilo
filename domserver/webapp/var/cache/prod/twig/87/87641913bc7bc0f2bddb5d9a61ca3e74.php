<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* jury/jury_macros.twig */
class __TwigTemplate_1a37161cae5c44b9e6de5b67f1860016 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/jury_macros.twig"));

        // line 14
        yield "
";
        // line 20
        yield "
";
        // line 35
        yield "
";
        // line 55
        yield "
";
        // line 86
        yield "
";
        // line 200
        yield "
";
        // line 235
        yield "
";
        // line 251
        yield "
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 1
    public function macro_select2_extrahead(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "select2_extrahead"));

            // line 2
            yield "
    <link rel=\"stylesheet\" href=\"";
            // line 3
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/select2.min.css"), "html", null, true);
            yield "\">
    <link rel=\"stylesheet\" href=\"";
            // line 4
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/select2-bootstrap-5-theme.min.css"), "html", null, true);
            yield "\">
    <script src=\"";
            // line 5
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/select2.min.js"), "html", null, true);
            yield "\"></script>
    <script>
        \$(function () {
            \$.fn.select2.defaults.set(\"theme\", \"bootstrap-5\");

            \$('select[multiple]').select2();
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 15
    public function macro_toggle_extrahead(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "toggle_extrahead"));

            // line 16
            yield "
    <link rel=\"stylesheet\" href=\"";
            // line 17
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/bootstrap-toggle.min.css"), "html", null, true);
            yield "\">
    <script src=\"";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/bootstrap-toggle.min.js"), "html", null, true);
            yield "\"></script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 21
    public function macro_toggle_autosubmit_extrafooter(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "toggle_autosubmit_extrafooter"));

            // line 22
            yield "    <script>
        \$(function() {
            \$('[data-toggle]').on('change', function() {
                var \$form = \$(this).closest('form');
                // We use a timeout of 300 ms here since the animation looks super
                // ugly if we do not do this.
                setTimeout(function() {
                    \$form.submit();
                }, 300);
            });
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 36
    public function macro_coloris_extrahead(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "coloris_extrahead"));

            // line 37
            yield "    <link rel=\"stylesheet\" href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/coloris.min.css"), "html", null, true);
            yield "\">
    <script src=\"";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/coloris.min.js"), "html", null, true);
            yield "\"></script>

    <script>
        function bindColor() {
            Coloris({
                el: '[data-color-picker]',
                clearButton: {
                    show: true
                }
            });
        }

        \$(function() {
            bindColor();
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 56
    public function macro_table_extrahead(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "table_extrahead"));

            // line 57
            yield "
    <link rel=\"stylesheet\" href=\"";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/dataTables.bootstrap5.min.css"), "html", null, true);
            yield "\">
    <script src=\"";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/dataTables.min.js"), "html", null, true);
            yield "\"></script>
    <script src=\"";
            // line 60
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("js/dataTables.bootstrap5.min.js"), "html", null, true);
            yield "\"></script>
    <style>
        .data-table td a:not(.showlink), .data-table td a:hover:not(.showlink) {
            text-decoration: none;
            color: inherit;
        }

        .data-table th {
            white-space: nowrap;
        }

        .data-table td {
            white-space: nowrap;
            padding-top: 1px;
            padding-bottom: 1px;
        }

        .dataTables_filter {
            text-align: inherit;
        }

        .table-wrapper {
            display: inline-block;
        }
    </style>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 87
    public function macro_table($data = null, $fields = null, $options = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "data" => $data,
            "fields" => $fields,
            "options" => $options,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "table"));

            // line 88
            yield "    <div class=\"table-wrapper\">
        <table style=\"width:auto\" class=\"data-table table table-sm table-striped
                ";
            // line 90
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "full_clickable", [], "any", true, true, false, 90) && CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "full_clickable", [], "any", false, false, false, 90))) {
                yield "table-full-clickable-cell";
            }
            yield "\">
            <thead class=\"\">
            <tr>";
            // line 93
            $context["num_actions"] = $this->env->getFilter('numTableActions')->getCallable()(($context["data"] ?? null));
            // line 94
            $context["default_sort"] = 0;
            // line 95
            $context["default_sort_order"] = "asc";
            // line 96
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["fields"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["key"] => $context["column"]) {
                // line 97
                if ((($tmp = ((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "default_sort", [], "any", true, true, false, 97)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "default_sort", [], "any", false, false, false, 97), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 98
                    $context["default_sort"] = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index0", [], "any", false, false, false, 98);
                    // line 99
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["column"], "default_sort_order", [], "any", true, true, false, 99)) {
                        // line 100
                        $context["default_sort_order"] = CoreExtension::getAttribute($this->env, $this->source, $context["column"], "default_sort_order", [], "any", false, false, false, 100);
                    }
                }
                // line 103
                yield "
                    <th scope=\"col\" class=\"";
                // line 105
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "sort", [], "any", true, true, false, 105) && CoreExtension::getAttribute($this->env, $this->source, $context["column"], "sort", [], "any", false, false, false, 105))) {
                    yield "sortable";
                }
                // line 106
                if (((!CoreExtension::getAttribute($this->env, $this->source, $context["column"], "search", [], "any", true, true, false, 106)) || CoreExtension::getAttribute($this->env, $this->source, $context["column"], "search", [], "any", false, false, false, 106))) {
                    yield " searchable";
                }
                yield "\">";
                // line 107
                if ((($tmp = ((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "raw", [], "any", true, true, false, 107)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "raw", [], "any", false, false, false, 107), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield CoreExtension::getAttribute($this->env, $this->source, $context["column"], "title", [], "any", false, false, false, 107);
                } else {
                    yield Twig\Extension\CoreExtension::nl2br($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "title", [], "any", false, false, false, 107), "html", null, true));
                }
                // line 108
                yield "</th>";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['key'], $context['column'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 110
            if ((($context["num_actions"] ?? null) > 0)) {
                // line 111
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(range(1, ($context["num_actions"] ?? null)));
                foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
                    // line 112
                    yield "
                        <th scope=\"col\"></th>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
            }
            // line 116
            yield "
            </tr>
            </thead>
            <tbody>";
            // line 120
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["data"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 121
                yield "
                <tr class=\"";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["row"], "cssclass", [], "any", true, true, false, 122)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "cssclass", [], "any", false, false, false, 122), "")) : ("")), "html", null, true);
                yield "\"";
                // line 123
                if (CoreExtension::getAttribute($this->env, $this->source, $context["row"], "style", [], "any", true, true, false, 123)) {
                    yield " style=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "style", [], "any", false, false, false, 123), "html", null, true);
                    yield "\"";
                }
                yield ">";
                // line 124
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["fields"] ?? null));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["key"] => $context["column"]) {
                    // line 125
                    $context["item"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "data", [], "any", false, false, false, 125), $context["key"], [], "any", false, false, false, 125);
                    // line 126
                    yield "
                        <td
                           class=\"";
                    // line 128
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "cssclass", [], "any", true, true, false, 128)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "cssclass", [], "any", false, false, false, 128), "")) : ("")), "html", null, true);
                    if ((($context["key"] == "status") && !CoreExtension::inFilter("disabled", CoreExtension::getAttribute($this->env, $this->source, $context["row"], "cssclass", [], "any", false, false, false, 128)))) {
                        yield " ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(App\Twig\TwigExtension::statusClass(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 128)), "html", null, true);
                    }
                    yield "\"";
                    // line 129
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "title", [], "any", true, true, false, 129)) {
                        yield " title=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "title", [], "any", false, false, false, 129), "html", null, true);
                        yield "\"";
                    }
                    // line 130
                    if ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "filterKey", [], "any", true, true, false, 130) && CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "filterValue", [], "any", true, true, false, 130))) {
                        yield " data-";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "filterKey", [], "any", false, false, false, 130), "html", null, true);
                        yield "=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "filterValue", [], "any", false, false, false, 130), "html", null, true);
                        yield "\"";
                    }
                    // line 131
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sortvalue", [], "any", true, true, false, 131)) {
                        yield " data-sort=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "sortvalue", [], "any", false, false, false, 131), "html", null, true);
                        yield "\"";
                    }
                    // line 132
                    yield "                                ";
                    if ((((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "render", [], "any", true, true, false, 132)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "render", [], "any", false, false, false, 132), "")) : ("")) == "entity_id_badge")) {
                        yield "style=\"text-align: right;\" ";
                    }
                    yield ">";
                    // line 133
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "link", [], "any", true, true, false, 133)) {
                        yield "<a href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "link", [], "any", false, false, false, 133), "html", null, true);
                        yield "\"";
                        if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "showlink", [], "any", true, true, false, 133)) {
                            yield " class=\"showlink\"";
                        }
                        yield ">";
                    } elseif ((CoreExtension::getAttribute($this->env, $this->source,                     // line 134
$context["row"], "link", [], "any", true, true, false, 134) &&  !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "toggle_partial", [], "any", true, true, false, 134))) {
                        yield "<a href=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "link", [], "any", false, false, false, 134), "html", null, true);
                        yield "\">";
                    }
                    // line 135
                    yield "                            ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "toggle_partial", [], "any", true, true, false, 135)) {
                        // line 136
                        yield "                                ";
                        yield from $this->load(("jury/partials/" . CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "toggle_partial", [], "any", false, false, false, 136)), 136)->unwrap()->yield(CoreExtension::merge($context, CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "partial_arguments", [], "any", false, false, false, 136)));
                        // line 137
                        yield "                            ";
                    } elseif (($context["key"] == "status")) {
                        // line 138
                        yield App\Twig\TwigExtension::statusIcon(((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", true, true, false, 138)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 138), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 138)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 138), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 138)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 138), "")) : ("")))));
                    } elseif ((                    // line 139
$context["key"] == "country")) {
                        // line 140
                        yield $this->extensions['App\Twig\TwigExtension']->countryFlag(((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", true, true, false, 140)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 140), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 140)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 140), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 140)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 140), "")) : ("")))));
                    } elseif ((                    // line 141
$context["key"] == "affiliation_logo")) {
                        // line 142
                        yield $this->extensions['App\Twig\TwigExtension']->affiliationLogo(((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", true, true, false, 142)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 142), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 142)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 142), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 142)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 142), "")) : ("")))), CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "title", [], "any", false, false, false, 142));
                    } elseif ((                    // line 143
$context["key"] == "warning_content")) {
                        // line 144
                        yield $this->extensions['App\Twig\TwigExtension']->printWarningContent(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 144));
                    } elseif ((                    // line 145
$context["key"] == "badges")) {
                        // line 146
                        yield "                                ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 146));
                        foreach ($context['_seq'] as $context["_key"] => $context["badge"]) {
                            // line 147
                            yield $this->extensions['App\Twig\TwigExtension']->problemBadge($context["badge"]);
                            yield "
                                ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['badge'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 149
                        yield "                            ";
                    } elseif ((((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "render", [], "any", true, true, false, 149)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "render", [], "any", false, false, false, 149), "")) : ("")) == "entity_id_badge")) {
                        // line 150
                        yield "                            ";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 150)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield $this->extensions['App\Twig\TwigExtension']->entityIdBadge(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 150), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "idPrefix", [], "any", true, true, false, 150)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "idPrefix", [], "any", false, false, false, 150), "")) : ("")));
                        }
                        // line 151
                        yield "                            ";
                    } else {
                        // line 152
                        if ((($tmp = ((CoreExtension::getAttribute($this->env, $this->source, $context["column"], "raw", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "raw", [], "any", false, false, false, 152), false)) : (false))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 152), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 152), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 152), "")) : (""))));
                        } else {
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "value", [], "any", false, false, false, 152), ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 152), "")) : ("")))) : (((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", true, true, false, 152)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "default", [], "any", false, false, false, 152), "")) : ("")))), "html", null, true);
                        }
                    }
                    // line 154
                    yield "                            ";
                    if (CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "icon", [], "any", true, true, false, 154)) {
                        yield "<i class=\"fas fa-";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "icon", [], "any", false, false, false, 154), "html", null, true);
                        yield "\"></i>";
                    }
                    // line 155
                    if ((CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "link", [], "any", true, true, false, 155) || (CoreExtension::getAttribute($this->env, $this->source, $context["row"], "link", [], "any", true, true, false, 155) &&  !CoreExtension::getAttribute($this->env, $this->source, ($context["item"] ?? null), "toggle_partial", [], "any", true, true, false, 155)))) {
                        yield "</a>";
                    }
                    // line 156
                    yield "                        </td>";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['key'], $context['column'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 158
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "actions", [], "any", false, false, false, 158));
                foreach ($context['_seq'] as $context["_key"] => $context["action"]) {
                    // line 159
                    yield "
                        <td>";
                    // line 161
                    if ((($tmp = $context["action"]) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 162
                        yield "
                                <a ";
                        // line 163
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["action"], "disabled", [], "any", true, true, false, 163) && CoreExtension::getAttribute($this->env, $this->source, $context["action"], "disabled", [], "any", false, false, false, 163))) {
                            yield "class=\"disabled\"";
                        }
                        yield " ";
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["action"], "link", [], "any", true, true, false, 163)) {
                            yield "href=\"";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "link", [], "any", false, false, false, 163), "html", null, true);
                            yield "\"";
                        }
                        yield " title=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "title", [], "any", false, false, false, 163), "html", null, true);
                        yield "\" ";
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["action"], "ajaxModal", [], "any", true, true, false, 163) && CoreExtension::getAttribute($this->env, $this->source, $context["action"], "ajaxModal", [], "any", false, false, false, 163))) {
                            yield "data-ajax-modal";
                        }
                        yield ">
                                    <i class=\"fas fa-";
                        // line 164
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "icon", [], "any", false, false, false, 164), "html", null, true);
                        yield "\"></i>
                                </a>";
                    }
                    // line 167
                    yield "
                        </td>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['action'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 170
                yield "
                </tr>";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 173
            yield "
            </tbody>
        </table>
    </div>
    <script>
        \$().ready(function () {
            \$('.data-table').DataTable({
                \"paging\": false,
                \"retrieve\": true,
                \"searching\": ";
            // line 182
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "searching", [], "any", true, true, false, 182)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "searching", [], "any", false, false, false, 182), "true")) : ("true")), "html", null, true);
            yield ",
                \"ordering\": ";
            // line 183
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "ordering", [], "any", true, true, false, 183)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "ordering", [], "any", false, false, false, 183), "true")) : ("true")), "html", null, true);
            yield ",
                \"order\": [[ ";
            // line 184
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["default_sort"] ?? null), "html", null, true);
            yield ", '";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["default_sort_order"] ?? null), "html", null, true);
            yield "']],
                \"info\": false,
                \"autoWidth\": true,
                \"language\": {
                    \"searchPlaceholder\": \"filter table\",
                    \"search\": \"_INPUT_\",
                },
                'aoColumnDefs': [
                    {aTargets: ['sortable'], bSortable: true},
                    {aTargets: ['searchable'], bSearchable: true},
                    {aTargets: ['_all'], bSortable: false, bSearchable: false}
                ],
            });
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 201
    public function macro_collection_scripts(...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "collection_scripts"));

            // line 202
            yield "    <script>
        var \$collectionHolder;

        \$(function () {
            \$collectionHolder = \$('[data-collection-holder]');
            \$collectionHolder.data('index', \$collectionHolder.find('tr').length);
            \$('[data-add]').on('click', function () {
                addCollectionItem(\$collectionHolder);
            });

            \$('[data-delete]').on('click', function () {
                \$(this).closest('tr').remove();
            });

            function addCollectionItem(\$collectionHolder) {
                var prototype = \$('[data-prototype]').text();
                var index = \$collectionHolder.data('index');
                prototype = prototype.replace(/__name__/g, index);
                \$collectionHolder.data('index', index + 1);
                var \$prototype = \$(prototype);
                \$prototype.find('[data-delete]').on('click', function () {
                    \$(this).closest('tr').remove();
                });

                \$collectionHolder.append(\$prototype);

                if (\$collectionHolder.data('after-add')) {
                    window[\$collectionHolder.data('after-add')]();
                }
            }
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 236
    public function macro_progress_bar($message = "", ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "message" => $message,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "progress_bar"));

            // line 237
            yield "    <div class=\"alert alert-info\">
        ";
            // line 238
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["message"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 239
                yield "            <p>";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["message"] ?? null), "html", null, true);
                yield "</p>
        ";
            }
            // line 241
            yield "        <div class=\"progress mt-2 mb-2\">
            <div id=\"progress-bar-progress\"
                 class=\"progress-bar progress-bar-animated progress-bar-striped\" style=\"width: 0;\">
                0%
            </div>
        </div>
        <div id=\"progress-bar-log\"></div>
        <div class=\"mt-4\" id=\"progress-bar-message\"></div>
    </div>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    // line 252
    public function macro_progress_loader($url = null, $data = null, ...$varargs): string|Markup
    {
        $macros = $this->macros;
        $context = [
            "url" => $url,
            "data" => $data,
            "varargs" => $varargs,
        ] + $this->env->getGlobals();

        $blocks = [];

        return ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "macro", "progress_loader"));

            // line 253
            yield "    <script>
        \$(function () {
            var \$progress = \$('#progress-bar-progress');
            var \$log = \$('#progress-bar-log');
            var \$message = \$('#progress-bar-message');

            var currentData = '';

            var consume = function(responseReader) {
                return responseReader.read().then(function(result) {
                    if (result.done) { return; }

                    var chunk = new TextDecoder().decode(result.value);
                    currentData += chunk;

                    if (currentData[currentData.length - 1] === \"}\") {
                        // Make sure we start at the last {
                        var data = JSON.parse(currentData.substring(currentData.lastIndexOf('{')));
                        currentData = '';

                        \$progress
                            .attr('style', 'width: ' + data.progress + '%;')
                            .text(data.progress + '%');

                        if (data.progress == '100') {
                            \$progress
                                .removeClass('progress-bar-animated')
                                .removeClass('progress-bar-striped')
                                .addClass('bg-success');
                        }

                        if (data.message) {
                            \$message.html(data.message);
                            return;
                        }

                        if (data.redirect) {
                            window.location.replace(data.redirect);
                            return;
                        }

                        \$log.html(data.log);
                    }

                    return consume(responseReader);
                });
            };
            fetch('";
            // line 300
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["url"] ?? null), "html", null, true);
            yield "', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    ";
            // line 304
            if ((($tmp = ($context["data"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "'Content-Type': 'application/x-www-form-urlencoded',";
            }
            // line 305
            yield "                },
                ";
            // line 306
            if ((($tmp = ($context["data"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield "body: '";
                yield ($context["data"] ?? null);
                yield "',";
            }
            // line 307
            yield "            }).then(function(response) {
                return consume(response.body.getReader());
            });
        });
    </script>
";
            
            $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/jury_macros.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  871 => 307,  865 => 306,  862 => 305,  858 => 304,  851 => 300,  802 => 253,  786 => 252,  768 => 241,  762 => 239,  760 => 238,  757 => 237,  742 => 236,  701 => 202,  687 => 201,  660 => 184,  656 => 183,  652 => 182,  641 => 173,  626 => 170,  619 => 167,  614 => 164,  596 => 163,  593 => 162,  591 => 161,  588 => 159,  584 => 158,  570 => 156,  566 => 155,  559 => 154,  552 => 152,  549 => 151,  544 => 150,  541 => 149,  533 => 147,  528 => 146,  526 => 145,  524 => 144,  522 => 143,  520 => 142,  518 => 141,  516 => 140,  514 => 139,  512 => 138,  509 => 137,  506 => 136,  503 => 135,  497 => 134,  488 => 133,  482 => 132,  476 => 131,  468 => 130,  462 => 129,  455 => 128,  451 => 126,  449 => 125,  432 => 124,  425 => 123,  422 => 122,  419 => 121,  402 => 120,  397 => 116,  389 => 112,  385 => 111,  383 => 110,  369 => 108,  363 => 107,  358 => 106,  354 => 105,  351 => 103,  347 => 100,  345 => 99,  343 => 98,  341 => 97,  324 => 96,  322 => 95,  320 => 94,  318 => 93,  311 => 90,  307 => 88,  290 => 87,  255 => 60,  251 => 59,  247 => 58,  244 => 57,  230 => 56,  204 => 38,  199 => 37,  185 => 36,  164 => 22,  150 => 21,  139 => 18,  135 => 17,  132 => 16,  118 => 15,  100 => 5,  96 => 4,  92 => 3,  89 => 2,  75 => 1,  66 => 251,  63 => 235,  60 => 200,  57 => 86,  54 => 55,  51 => 35,  48 => 20,  45 => 14,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/jury_macros.twig", "/opt/domjudge/domserver/webapp/templates/jury/jury_macros.twig");
    }
}
