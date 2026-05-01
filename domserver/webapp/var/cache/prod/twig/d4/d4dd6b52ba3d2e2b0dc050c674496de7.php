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

/* public/menu.html.twig */
class __TwigTemplate_d70402bfecaecb43bd4d5b8de71d02ef extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "public/menu.html.twig"));

        // line 1
        yield "<nav class=\"navbar navbar-expand-md navbar-light bg-light fixed-top\">
  <div class=\"container-fluid\">
    <a class=\"navbar-brand hidden-sm-down\" href=\"";
        // line 3
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_index");
        yield "\">DOMjudge</a>
    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#menuDefault\"
            aria-controls=\"menuDefault\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"navbar-toggler-icon\"></span>
    </button>

    ";
        // line 9
        $context["current_route"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 9), "attributes", [], "any", false, false, false, 9), "get", ["_route"], "method", false, false, false, 9);
        // line 10
        yield "
    <div class=\"collapse navbar-collapse\" id=\"menuDefault\">
        <ul class=\"navbar-nav me-auto\">
            <li class=\"nav-item\">
                <a class=\"nav-link";
        // line 14
        if (CoreExtension::inFilter(($context["current_route"] ?? null), ["public_index", "public_team"])) {
            yield " active";
        }
        yield "\"
                    href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_index");
        yield "\"><i class=\"fas fa-list-ol\"></i> Scoreboard</a>
            </li>
            <li class=\"nav-item\">
                ";
        // line 18
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || ( !(null === ($context["current_public_contest"] ?? null)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["current_public_contest"] ?? null), "freezeData", [], "any", false, false, false, 18), "started", [], "any", false, false, false, 18)))) {
            // line 19
            yield "                    <a class=\"nav-link";
            if ((($context["current_route"] ?? null) == "public_problems")) {
                yield " active";
            }
            yield "\"
                        href=\"";
            // line 20
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("public_problems");
            yield "\">
                        <i class=\"fas fa-book-open\"></i> Problemset
                    </a>
                ";
        } else {
            // line 24
            yield "                    <a class=\"nav-link disabled\"><i class=\"fas fa-book-open\"></i> Problemset</a>
                ";
        }
        // line 26
        yield "            </li>

            ";
        // line 28
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_TEAM")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"";
            // line 30
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_index");
            yield "\">
                        <i class=\"fas fa-arrow-right\"></i> Team
                    </a>
                </li>
            ";
        }
        // line 35
        yield "
            ";
        // line 36
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_BALLOON"))) {
            // line 37
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"";
            // line 38
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_index");
            yield "\"><i class=\"fas fa-arrow-right\"></i> Jury</a>
                </li>
            ";
        }
        // line 41
        yield "        </ul>

        ";
        // line 43
        yield from $this->load("partials/menu_login_logout_button.html.twig", 43)->unwrap()->yield($context);
        // line 44
        yield "
        <ul class=\"navbar-nav\">
            ";
        // line 46
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["current_public_contests"] ?? null)) > 1)) {
            // line 47
            yield "                ";
            yield from $this->load("partials/menu_change_contest.html.twig", 47)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_public_contest"] ?? null), "contests" => ($context["current_public_contests"] ?? null), "change_path" => "public_change_contest", "show_no_contest" => false]));
            // line 48
            yield "            ";
        }
        // line 49
        yield "        </ul>

        ";
        // line 51
        yield from $this->load("partials/menu_countdown.html.twig", 51)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_public_contest"] ?? null)]));
        // line 52
        yield "    </div>
  </div>
</nav>
";
        // line 55
        yield from $this->load("partials/scoreboard_progress_bar.html.twig", 55)->unwrap()->yield(CoreExtension::merge($context, ["margin" =>  -9, "contest" => ($context["current_public_contest"] ?? null)]));
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "public/menu.html.twig";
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
        return array (  158 => 55,  153 => 52,  151 => 51,  147 => 49,  144 => 48,  141 => 47,  139 => 46,  135 => 44,  133 => 43,  129 => 41,  123 => 38,  120 => 37,  118 => 36,  115 => 35,  107 => 30,  104 => 29,  102 => 28,  98 => 26,  94 => 24,  87 => 20,  80 => 19,  78 => 18,  72 => 15,  66 => 14,  60 => 10,  58 => 9,  49 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "public/menu.html.twig", "/opt/domjudge/domserver/webapp/templates/public/menu.html.twig");
    }
}
