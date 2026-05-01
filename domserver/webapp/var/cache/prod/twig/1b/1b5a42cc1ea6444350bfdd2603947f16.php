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

/* jury/entity_id_badge.html.twig */
class __TwigTemplate_f39838b3c031ac3041b0c7bebcab8a14 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/entity_id_badge.html.twig"));

        // line 1
        yield "<span class=\"badge text-bg-secondary id-badge\" data-bs-toggle=\"tooltip\" data-bs-placement=\"top\" title=\"";
        if ((array_key_exists("label", $context) && Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["label"] ?? null)))) {
            yield "Label: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["label"] ?? null), "html", null, true);
            yield ", ";
        }
        if ((($tmp =  !(null === ($context["externalId"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "External ID: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalId"] ?? null), "html", null, true);
            yield ", ";
        }
        yield "Internal ID: ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["idPrefix"] ?? null), "html", null, true);
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id"] ?? null), "html", null, true);
        yield "\">
    ";
        // line 2
        if ((array_key_exists("label", $context) && Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["label"] ?? null)))) {
            // line 3
            yield "        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["label"] ?? null), "html", null, true);
            yield "
    ";
        } elseif ((($tmp =  !(null ===         // line 4
($context["externalId"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 5
            yield "        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["externalId"] ?? null), "html", null, true);
            yield "
    ";
        } else {
            // line 7
            yield "        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["idPrefix"] ?? null), "html", null, true);
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id"] ?? null), "html", null, true);
            yield "
    ";
        }
        // line 9
        yield "</span>
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/entity_id_badge.html.twig";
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
        return array (  84 => 9,  77 => 7,  71 => 5,  69 => 4,  64 => 3,  62 => 2,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/entity_id_badge.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/entity_id_badge.html.twig");
    }
}
