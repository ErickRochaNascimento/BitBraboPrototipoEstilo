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

/* public/scoreboard_category_color.css.twig */
class __TwigTemplate_d1c7633597bb56a5cbeec9388d192aae extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "public/scoreboard_category_color.css.twig"));

        // line 2
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["backgroundColors"] ?? null));
        foreach ($context['_seq'] as $context["i"] => $context["color"]) {
            // line 3
            yield "    ";
            $context["colorClass"] = Twig\Extension\CoreExtension::replace($context["color"], ["#" => "_"]);
            // line 4
            yield "
    .cl";
            // line 5
            yield ($context["colorClass"] ?? null);
            yield " {
        background-color: ";
            // line 6
            yield $context["color"];
            yield ";
    }

    ";
            // line 9
            $context["cMin"] = $this->extensions['App\Twig\TwigExtension']->hexColorToRGBA($context["color"], 0);
            // line 10
            yield "    ";
            $context["cMax"] = $this->extensions['App\Twig\TwigExtension']->hexColorToRGBA($context["color"], 1);
            // line 11
            yield "
    .cl";
            // line 12
            yield ($context["colorClass"] ?? null);
            yield " .forceWidth.toolong:after {
        background: linear-gradient(to right,
            ";
            // line 14
            yield ($context["cMin"] ?? null);
            yield " 0%,
            ";
            // line 15
            yield ($context["cMax"] ?? null);
            yield " 96%);
    }
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['i'], $context['color'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "public/scoreboard_category_color.css.twig";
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
        return array (  82 => 15,  78 => 14,  73 => 12,  70 => 11,  67 => 10,  65 => 9,  59 => 6,  55 => 5,  52 => 4,  49 => 3,  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "public/scoreboard_category_color.css.twig", "/opt/domjudge/domserver/webapp/templates/public/scoreboard_category_color.css.twig");
    }
}
