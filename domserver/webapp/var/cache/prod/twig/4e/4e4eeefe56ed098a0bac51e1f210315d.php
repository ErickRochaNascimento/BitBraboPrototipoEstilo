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

/* team/menu.html.twig */
class __TwigTemplate_e99389db4c2dd48f94d82733270caa18 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "team/menu.html.twig"));

        // line 1
        yield "<nav class=\"navbar navbar-expand-md navbar-dark bg-dark fixed-top\">
  <div class=\"container-fluid\">
    <a class=\"navbar-brand hidden-sm-down\" href=\"";
        // line 3
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_index");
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
    <div class=\"collapse navbar-collapse\" id=\"menuDefault\" data-update-url=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_ajax_updates");
        yield "\">
        <ul class=\"navbar-nav me-auto\">
            <li class=\"nav-item\">
                <a class=\"nav-link";
        // line 14
        if (CoreExtension::inFilter(($context["current_route"] ?? null), ["team_index", "team_clarification", "team_clarification_add", "team_submission"])) {
            yield " active";
        }
        yield "\"
                    href=\"";
        // line 15
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_index");
        yield "\"><i class=\"fas fa-home\"></i> Home</a>
            </li>
            <li class=\"nav-item\">
                ";
        // line 18
        if (( !(null === ($context["current_team_contest"] ?? null)) && ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["current_team_contest"] ?? null), "freezeData", [], "any", false, false, false, 18), "started", [], "any", false, false, false, 18)))) {
            // line 19
            yield "                    <a class=\"nav-link";
            if ((($context["current_route"] ?? null) == "team_problems")) {
                yield " active";
            }
            yield "\"
                        href=\"";
            // line 20
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_problems");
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
        // line 27
        if ((($tmp = ($context["show_languages_to_teams"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 28
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 29
            if ((($context["current_route"] ?? null) == "team_languages")) {
                yield " active";
            }
            yield "\"
                       href=\"";
            // line 30
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_languages");
            yield "\"><i class=\"fas fa-language\"></i> Languages</a>
                </li>
            ";
        }
        // line 33
        yield "            ";
        if ((($tmp = ($context["have_printing"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 34
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 35
            if ((($context["current_route"] ?? null) == "team_print")) {
                yield " active";
            }
            yield "\"
                        href=\"";
            // line 36
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_print");
            yield "\"><i class=\"fas fa-file-alt\"></i> Print</a>
                </li>
            ";
        }
        // line 39
        yield "            ";
        if ((($tmp = ($context["enable_ranking"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 40
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 41
            if (CoreExtension::inFilter(($context["current_route"] ?? null), ["team_scoreboard", "team_team"])) {
                yield " active";
            }
            yield "\"
                        href=\"";
            // line 42
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_scoreboard");
            yield "\"><i class=\"fas fa-list-ol\"></i> Scoreboard</a>
                </li>
            ";
        }
        // line 45
        yield "            ";
        if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(($context["doc_links"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 46
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 47
            if (CoreExtension::inFilter(($context["current_route"] ?? null), ["team_docs"])) {
                yield " active";
            }
            yield "\"
                        href=\"";
            // line 48
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_docs");
            yield "\"><i class=\"fas fa-file-alt\"></i> Docs</a>
                </li>
            ";
        }
        // line 51
        yield "
            ";
        // line 52
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_BALLOON"))) {
            // line 53
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" href=\"";
            // line 54
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_index");
            yield "\"><i class=\"fas fa-arrow-right\"></i> Jury</a>
                </li>
            ";
        }
        // line 57
        yield "        </ul>

        <div class=\"ml-auto me-3\">
            <a class=\"nav-link d-none\" id=\"notify_enable\">
                <span class=\"btn btn-warning btn-sm\">
                    <i class=\"fas fa-bell fa-fw\"></i> Enable Notifications
                </span>
            </a>
            <a class=\"nav-link d-none\" id=\"notify_disable\">
                <span class=\"btn btn-secondary btn-sm\">
                    <i class=\"fas fa-bell-slash fa-fw\"></i> Disable Notifications
                </span>
            </a>

        </div>
        <div class=\"ml-auto me-3\">
            ";
        // line 73
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || ( !(null === ($context["current_team_contest"] ?? null)) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["current_team_contest"] ?? null), "freezeData", [], "any", false, false, false, 73), "started", [], "any", false, false, false, 73)))) {
            // line 74
            yield "                <a class=\"nav-link\" data-ajax-modal data-ajax-modal-after=\"initSubmitModal\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_submit");
            yield "\">
                    <span class=\"btn btn-success btn-sm\">
                        <i class=\"fas fa-cloud-upload-alt\"></i> Submit
                    </span>
                </a>
            ";
        } else {
            // line 80
            yield "                <a class=\"nav-link\">
                    <span class=\"btn btn-success btn-sm disabled\">
                        <i class=\"fas fa-cloud-upload-alt\"></i> Submit
                    </span>
                </a>
            ";
        }
        // line 86
        yield "        </div>

        ";
        // line 88
        yield from $this->load("partials/menu_login_logout_button.html.twig", 88)->unwrap()->yield(CoreExtension::merge($context, ["confirmLogout" => true]));
        // line 89
        yield "
        <ul class=\"navbar-nav\">
            ";
        // line 91
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["current_team_contests"] ?? null)) > 1)) {
            // line 92
            yield "                ";
            yield from $this->load("partials/menu_change_contest.html.twig", 92)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_team_contest"] ?? null), "contests" => ($context["current_team_contests"] ?? null), "change_path" => "team_change_contest", "show_no_contest" => false]));
            // line 93
            yield "            ";
        }
        // line 94
        yield "        </ul>

        ";
        // line 96
        yield from $this->load("partials/menu_countdown.html.twig", 96)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_team_contest"] ?? null)]));
        // line 97
        yield "    </div>
  </div>
</nav>
";
        // line 100
        yield from $this->load("partials/scoreboard_progress_bar.html.twig", 100)->unwrap()->yield(CoreExtension::merge($context, ["margin" =>  -16, "contest" => ($context["current_team_contest"] ?? null)]));
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "team/menu.html.twig";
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
        return array (  256 => 100,  251 => 97,  249 => 96,  245 => 94,  242 => 93,  239 => 92,  237 => 91,  233 => 89,  231 => 88,  227 => 86,  219 => 80,  209 => 74,  207 => 73,  189 => 57,  183 => 54,  180 => 53,  178 => 52,  175 => 51,  169 => 48,  163 => 47,  160 => 46,  157 => 45,  151 => 42,  145 => 41,  142 => 40,  139 => 39,  133 => 36,  127 => 35,  124 => 34,  121 => 33,  115 => 30,  109 => 29,  106 => 28,  104 => 27,  101 => 26,  97 => 24,  90 => 20,  83 => 19,  81 => 18,  75 => 15,  69 => 14,  63 => 11,  60 => 10,  58 => 9,  49 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "team/menu.html.twig", "/opt/domjudge/domserver/webapp/templates/team/menu.html.twig");
    }
}
