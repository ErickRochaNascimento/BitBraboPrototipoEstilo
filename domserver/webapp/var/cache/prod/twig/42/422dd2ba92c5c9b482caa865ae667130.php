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

/* jury/judgehosts.html.twig */
class __TwigTemplate_6d816e23e102eed14e313f43447753df extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/judgehosts.html.twig"));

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

        yield "Judgehosts - ";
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
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 12
        yield "
    <h1>Judgehosts</h1>

    <div data-ajax-refresh-target>
        ";
        // line 16
        yield from $this->load("jury/partials/judgehost_list.html.twig", 16)->unwrap()->yield($context);
        // line 17
        yield "    </div>";
        // line 19
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 20
            yield "
        <div class=\"mb-4\">
            <form action=\"";
            // line 22
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehost_enable_all");
            yield "\" method=\"post\" class=\"d-inline\">
                <button type=\"submit\" name=\"cmd-enable\" class=\"btn btn-success\">
                    <i class=\"fas fa-play\"></i>
                    Start all judgehosts
                </button>
            </form>
            <form action=\"";
            // line 28
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehost_disable_all");
            yield "\" method=\"post\" class=\"d-inline\">
                <button type=\"submit\" name=\"cmd-disable\" class=\"btn btn-warning\">
                    <i class=\"fas fa-pause\"></i>
                    Pause all judgehosts
                </button>
            </form>
            ";
            // line 34
            if ((($tmp =  !($context["all_checked_in_recently"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 35
                yield "                <form action=\"";
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehost_autohide");
                yield "\" method=\"post\" class=\"d-inline\">
                    <button type=\"submit\" name=\"cmd-autohide\" class=\"btn btn-warning\">
                        <i class=\"fas fa-trash\"></i>
                        Auto-hide judgehosts
                    </button>
                </form>
            ";
            }
            // line 42
            yield "            <div class=\"d-inline\">
                ";
            // line 43
            yield $this->extensions['App\Twig\TwigExtension']->button($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehost_edit", ["include_hidden" => false]), "Edit visible judgehosts", "secondary", "edit");
            yield "
                ";
            // line 44
            yield $this->extensions['App\Twig\TwigExtension']->button($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehost_edit"), "Edit all judgehosts", "secondary", "edit");
            yield "
            </div>
        </div>";
        }
        // line 49
        yield "
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/judgehosts.html.twig";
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
        return array (  175 => 49,  169 => 44,  165 => 43,  162 => 42,  151 => 35,  149 => 34,  140 => 28,  131 => 22,  127 => 20,  125 => 19,  123 => 17,  121 => 16,  115 => 12,  105 => 11,  95 => 8,  90 => 7,  80 => 6,  62 => 4,  54 => 1,  52 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/judgehosts.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/judgehosts.html.twig");
    }
}
