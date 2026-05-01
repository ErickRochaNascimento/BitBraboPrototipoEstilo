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

/* jury/clarifications.html.twig */
class __TwigTemplate_6b762112720c7c22092d6dffc76bcf30 extends Template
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

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'extrahead' => [$this, 'block_extrahead'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "jury/base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/clarifications.html.twig"));

        // line 2
        $macros["͜macros"] = $this->macros["͜macros"] = $this->load("jury/jury_macros.twig", 2)->unwrap();
        // line 1
        $this->parent = $this->load("jury/base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Clarifications - ";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 6
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_extrahead(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extrahead"));

        // line 7
        yield "    ";
        yield from $this->yieldParentBlock("extrahead", $context, $blocks);
        yield "
    ";
        // line 8
        yield $macros["͜macros"]->getTemplateForMacro("macro_table_extrahead", $context, 8, $this->getSourceContext())->macro_table_extrahead(...[]);
        yield "
    <style>
        .data-table td a, .data-table td a:hover {
            display: inline;
        }
    </style>
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 16
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 17
        yield "
    <h1>Clarifications</h1>";
        // line 20
        if (Twig\Extension\CoreExtension::testEmpty(($context["current_contests"] ?? null))) {
            // line 21
            yield "
        <div class=\"alert alert-danger\">No active contests</div>";
        } else {
            // line 24
            yield "
        <div class=\"float-end\">
            <a href=\"";
            // line 26
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_html_export_clarifications");
            yield "\" target=\"_blank\" class=\"btn btn-secondary btn-sm\">
                <i class=\"fas fa-print\"></i> Print clarifications
            </a>
            <a href=\"";
            // line 29
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_clarification_new");
            yield "\" class=\"btn btn-primary btn-sm\">
                <i class=\"fas fa-envelope\"></i> Send clarification
            </a>
        </div>

        <div class=\"btn-group btn-group-sm mb-3\" role=\"group\">
            <span class=\"input-group-text listtoggles\">Filter:</span>
            ";
            // line 36
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(["all", "new", "handled", "general"]);
            foreach ($context['_seq'] as $context["_key"] => $context["type"]) {
                // line 37
                yield "                <input type=\"radio\" name=\"filter\" autocomplete=\"off\" class=\"btn-check\" value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["type"], "html", null, true);
                yield "\" id=\"filter";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["type"], "html", null, true);
                yield "\"
                       ";
                // line 38
                if ((($context["type"] == "all") && (($context["currentFilter"] ?? null) == null))) {
                    yield "checked";
                }
                // line 39
                yield "                       ";
                if ((($context["type"] != "all") && (($context["currentFilter"] ?? null) == $context["type"]))) {
                    yield "checked";
                }
                // line 40
                yield "                >
                <label class=\"btn btn-secondary\" for=\"filter";
                // line 41
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["type"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), $context["type"]), "html", null, true);
                yield "</label>
            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['type'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 43
            yield "        </div>

        ";
            // line 45
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["queues"] ?? null)) > 0)) {
                // line 46
                yield "            <div class=\"btn-group btn-group-sm mb-3\" role=\"group\">
                <span class=\"input-group-text listtoggles\">Queue:</span>
                <input type=\"radio\" name=\"queue\" autocomplete=\"off\" id=\"queueall\" class=\"btn-check\" value=\"all\"
                       ";
                // line 49
                if ((($context["currentQueue"] ?? null) == "all")) {
                    yield "checked";
                }
                yield ">
                <label class=\"btn btn-secondary\" for=\"queueall\">All</label>
                <input type=\"radio\" name=\"queue\" autocomplete=\"off\" id=\"queueunassigned\" class=\"btn-check\" value=\"unassigned\"
                       ";
                // line 52
                if ((($context["currentQueue"] ?? null) == "unassigned")) {
                    yield "checked";
                }
                yield ">
                <label class=\"btn btn-secondary\" for=\"queueunassigned\">Unassigned</label>";
                // line 54
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["queues"] ?? null));
                foreach ($context['_seq'] as $context["queue"] => $context["name"]) {
                    // line 55
                    yield "                    <input type=\"radio\" name=\"queue\" autocomplete=\"off\" class=\"btn-check\" id=\"queue";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["queue"], "html", null, true);
                    yield "\" value=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["queue"], "html", null, true);
                    yield "\"
                           ";
                    // line 56
                    if ((($context["currentQueue"] ?? null) == $context["queue"])) {
                        yield "checked";
                    }
                    yield ">
                    <label class=\"btn btn-secondary\" for=\"queue";
                    // line 57
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["queue"], "html", null, true);
                    yield "\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["name"], "html", null, true);
                    yield "</label>";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['queue'], $context['name'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 59
                yield "            </div>
        ";
            }
            // line 61
            yield "
        ";
            // line 62
            if (((null === ($context["currentFilter"] ?? null)) || (($context["currentFilter"] ?? null) == "new"))) {
                // line 63
                yield "            <h3 id=\"newrequests\">New requests</h3>";
                // line 64
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["newClarifications"] ?? null)) == 0)) {
                    // line 65
                    yield "                <p class=\"nodata\">No new clarification requests.</p>";
                } else {
                    // line 67
                    yield from $this->load("jury/partials/clarification_list.html.twig", 67)->unwrap()->yield(CoreExtension::merge($context, ["clarifications" => ($context["newClarifications"] ?? null), "direction" => "from"]));
                }
                // line 69
                yield "        ";
            }
            // line 70
            yield "
        ";
            // line 71
            if (((null === ($context["currentFilter"] ?? null)) || (($context["currentFilter"] ?? null) == "handled"))) {
                // line 72
                yield "            <h3 id=\"oldrequests\" class=\"mt-4\">Handled requests</h3>";
                // line 73
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["oldClarifications"] ?? null)) == 0)) {
                    // line 74
                    yield "                <p class=\"nodata\">No old clarification requests.</p>";
                } else {
                    // line 76
                    yield from $this->load("jury/partials/clarification_list.html.twig", 76)->unwrap()->yield(CoreExtension::merge($context, ["clarifications" => ($context["oldClarifications"] ?? null), "direction" => "from"]));
                }
                // line 78
                yield "        ";
            }
            // line 79
            yield "
        ";
            // line 80
            if (((null === ($context["currentFilter"] ?? null)) || (($context["currentFilter"] ?? null) == "general"))) {
                // line 81
                yield "            <h3 id=\"clarifications\" class=\"mt-4\">General clarifications</h3>";
                // line 82
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["generalClarifications"] ?? null)) == 0)) {
                    // line 83
                    yield "                <p class=\"nodata\">No general clarifications.</p>";
                } else {
                    // line 85
                    yield from $this->load("jury/partials/clarification_list.html.twig", 85)->unwrap()->yield(CoreExtension::merge($context, ["clarifications" => ($context["generalClarifications"] ?? null), "direction" => "to"]));
                }
                // line 87
                yield "        ";
            }
        }
        // line 89
        yield "
    <script>
        function doSwitch() {
            // Fallback the queue to all, since it might not be defined.
            window.location = '";
        // line 93
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_clarifications", ["queue" => "REPLACE_QUEUE", "filter" => "REPLACE_FILTER"]), "html", null, true);
        yield "'
                .replace('REPLACE_QUEUE', \$('input[name=queue]:checked').val() || 'all')
                .replace('REPLACE_FILTER', \$('input[name=filter]:checked').val())
                .replace('&amp;', '&');
        }
        \$().ready(function () {
            \$('.qbut').on('change', function () {
                var icon = \$(\"#qig\" + \$(this).attr('data-clarid') );
                icon.html('<i class=\"fas fa-spinner fa-spin\"></i>');
                var parenttd = \$(this).closest('td');
                var parenttr = \$(this).closest('tr');
                var newname = \$(this).closest('label').text().trim();
                \$.post(\"";
        // line 105
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_clarification_change_queue", ["clarId" => 12345]);
        yield "\".replace('12345', \$(this).attr('data-clarid')),
                    {'queue': \$(this).val()})
                    .done(function( data ) {
                        if ( data ) {
                            parenttd.attr('data-search', newname);
                            icon.html('<i class=\"fas fa-check\"></i>');
                        } else {
                            icon.html('<i class=\"fas fa-times\"></i>');
                        }
                    });
            });

            \$('input[name=queue]').on('change', doSwitch);
            \$('input[name=filter]').on('change', doSwitch);
        });
    </script>

";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/clarifications.html.twig";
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
        return array (  313 => 105,  298 => 93,  292 => 89,  288 => 87,  285 => 85,  282 => 83,  280 => 82,  278 => 81,  276 => 80,  273 => 79,  270 => 78,  267 => 76,  264 => 74,  262 => 73,  260 => 72,  258 => 71,  255 => 70,  252 => 69,  249 => 67,  246 => 65,  244 => 64,  242 => 63,  240 => 62,  237 => 61,  233 => 59,  224 => 57,  218 => 56,  211 => 55,  207 => 54,  201 => 52,  193 => 49,  188 => 46,  186 => 45,  182 => 43,  172 => 41,  169 => 40,  164 => 39,  160 => 38,  153 => 37,  149 => 36,  139 => 29,  133 => 26,  129 => 24,  125 => 21,  123 => 20,  120 => 17,  110 => 16,  95 => 8,  90 => 7,  80 => 6,  62 => 4,  54 => 1,  52 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/clarifications.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/clarifications.html.twig");
    }
}
