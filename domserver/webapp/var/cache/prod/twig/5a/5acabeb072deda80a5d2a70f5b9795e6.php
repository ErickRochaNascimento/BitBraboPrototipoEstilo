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

/* jury/menu.html.twig */
class __TwigTemplate_3aa431e6e63532ce6491a5ee4a2d5a61 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/menu.html.twig"));

        // line 1
        yield "<nav class=\"navbar navbar-expand-md navbar-dark bg-dark fixed-top ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "debug", [], "any", false, false, false, 1)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " devmode ";
        }
        yield "\">
  <div class=\"container-fluid\">
    <a class=\"navbar-brand hidden-sm-down\" href=\"";
        // line 3
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_index");
        yield "\">DOMjudge</a>
    <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#menuDefault\" aria-controls=\"menuDefault\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
        <span class=\"navbar-toggler-icon\"></span>
    </button>

    ";
        // line 8
        $context["current_route"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "request", [], "any", false, false, false, 8), "attributes", [], "any", false, false, false, 8), "get", ["_route"], "method", false, false, false, 8);
        // line 9
        yield "
    <div class=\"collapse navbar-collapse\" id=\"menuDefault\" data-update-url=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_ajax_updates");
        yield "\">
        <ul class=\"navbar-nav me-auto\">

            ";
        // line 13
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_BALLOON")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 14
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 15
            if ((($context["current_route"] ?? null) == "jury_balloons")) {
                yield " active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_balloons");
            yield "\">
                        <i class=\"fas fa-map-marker-alt\"></i> balloons
                        <span class=\"badge text-bg-info\" id=\"num-alerts-balloons\"></span>
                    </a>
                </li>
            ";
        }
        // line 21
        yield "
            ";
        // line 22
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 23
            yield "                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle";
            // line 24
            if (((is_string($_v0 = ($context["current_route"] ?? null)) && is_string($_v1 = "jury_judgehost") && str_starts_with($_v0, $_v1)) || (($context["current_route"] ?? null) == "jury_internal_errors"))) {
                yield " active";
            }
            yield "\" href=\"#\" id=\"navbarDropdownJudgehosts\" role=\"button\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
                        <i class=\"fas fa-gavel\"></i> judgehosts
                        <span class=\"badge text-bg-warning\" id=\"num-alerts-judgehosts\"></span>
                        <span class=\"badge text-bg-danger\" id=\"num-alerts-internalerrors\"></span>
                    </a>
                    <div class=\"dropdown-menu\" aria-labelledby=\"navbarDropdown\">
                        <a class=\"dropdown-item ";
            // line 30
            if ((is_string($_v2 = ($context["current_route"] ?? null)) && is_string($_v3 = "jury_judgehost") && str_starts_with($_v2, $_v3))) {
                yield "active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_judgehosts");
            yield "\" id=\"menu_judgehosts\">
                            <i class=\"fas fa-server fa-fw\"></i> judgehosts <span class=\"badge text-bg-warning\" id=\"num-alerts-judgehosts-sub\"></span>
                        </a>
                        <a class=\"dropdown-item dropdown-disabled ";
            // line 33
            if ((($context["current_route"] ?? null) == "jury_internal_errors")) {
                yield "active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_internal_errors");
            yield "\" id=\"menu_internal_error\">
                            <i class=\"fas fa-bolt fa-fw\"></i> internal error <span class=\"badge text-bg-danger\" id=\"num-alerts-internalerrors-sub\"></span>
                        </a>
                    </div>
                </li>
            ";
        }
        // line 39
        yield "
            ";
        // line 40
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_CLARIFICATION_RW")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 41
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 42
            if ((is_string($_v4 = ($context["current_route"] ?? null)) && is_string($_v5 = "jury_clarification") && str_starts_with($_v4, $_v5))) {
                yield " active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_clarifications");
            yield "\" id=\"menu_clarifications\"><i class=\"fas fa-comments\"></i> clarifications <span class=\"badge text-bg-info\" id=\"num-alerts-clarifications\"></span></a>
                </li>
            ";
        }
        // line 45
        yield "
            ";
        // line 46
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 47
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 48
            if ((is_string($_v6 = ($context["current_route"] ?? null)) && is_string($_v7 = "jury_submission") && str_starts_with($_v6, $_v7))) {
                yield " active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_submissions");
            yield "\"><i class=\"fas fa-file-code\"></i> submissions</a>
                </li>

                ";
            // line 51
            if ((($tmp = ($context["show_shadow_differences"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 52
                yield "                    <li class=\"nav-item dropdown\">
                        <a class=\"nav-link dropdown-toggle";
                // line 53
                if (((($context["current_route"] ?? null) == "jury_shadow_differences") || (is_string($_v8 = ($context["current_route"] ?? null)) && is_string($_v9 = "jury_external_contest") && str_starts_with($_v8, $_v9)))) {
                    yield " active";
                }
                yield "\"
                            href=\"#\" id=\"navbarDropdownShadow\" role=\"button\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
                            <i class=\"fas fa-copy\"></i> shadowing
                            <span class=\"badge text-bg-danger\" id=\"num-alerts-shadowdifferences\"></span>
                            <span class=\"badge text-bg-warning\" id=\"num-alerts-externalcontest\"></span>
                        </a>
                        <div class=\"dropdown-menu\" aria-labelledby=\"navbarDropdown\">
                            <a class=\"dropdown-item ";
                // line 60
                if ((null === ($context["current_contest"] ?? null))) {
                    yield "dropdown-disabled";
                }
                yield " ";
                if ((($context["current_route"] ?? null) == "jury_shadow_differences")) {
                    yield "active";
                }
                yield "\"
                                ";
                // line 61
                if ((($tmp =  !(null === ($context["current_contest"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_shadow_differences");
                    yield "\"";
                }
                yield " id=\"menu_shadow_differences\">
                                <i class=\"fas fa-not-equal fa-fw\"></i> shadow differences <span class=\"badge text-bg-danger\" id=\"num-alerts-shadowdifferences-sub\"></span>
                            </a>
                            <a class=\"dropdown-item ";
                // line 64
                if ((null === ($context["current_contest"] ?? null))) {
                    yield "dropdown-disabled";
                }
                yield " ";
                if ((is_string($_v10 = ($context["current_route"] ?? null)) && is_string($_v11 = "jury_external_contest") && str_starts_with($_v10, $_v11))) {
                    yield "active";
                }
                yield "\"
                                ";
                // line 65
                if ((($tmp =  !(null === ($context["current_contest"] ?? null))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "href=\"";
                    yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_external_contest");
                    yield "\"";
                }
                yield " id=\"menu_external_contest\">
                                <i class=\"fas fa-laptop-code fa-fw\"></i> external contest <span class=\"badge text-bg-warning\" id=\"num-alerts-externalcontest-sub\"></span>
                            </a>
                        </div>
                    </li>
                ";
            }
            // line 71
            yield "
                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 73
            if ((($context["current_route"] ?? null) == "jury_rejudgings")) {
                yield " active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_rejudgings");
            yield "\" id=\"menu_rejudgings\"><i class=\"fas fa-sync\"></i> rejudgings <span class=\"badge text-bg-info\" id=\"num-alerts-rejudgings\"></span></a>
                </li>
            ";
        }
        // line 76
        yield "
            ";
        // line 77
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_JURY") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_BALLOON"))) {
            // line 78
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link";
            // line 79
            if ((($context["current_route"] ?? null) == "jury_scoreboard")) {
                yield " active";
            }
            yield "\" href=\"";
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_scoreboard");
            yield "\"><i class=\"fas fa-list-ol\"></i> scoreboard</a>
                </li>
            ";
        }
        // line 82
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_TEAM")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 83
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" target=\"_top\" href=\"";
            // line 84
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("team_index");
            yield "\"><i class=\"fas fa-arrow-right\"></i> team</a>
                </li>
            ";
        }
        // line 87
        yield "        </ul>

        ";
        // line 89
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "debug", [], "any", false, false, false, 89)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 90
            yield "            <ul class=\"navbar-nav ms-auto\">
                <li class=\"nav-item\">
                    <i class=\"fa-brands fa-dev fa-2x devmode-icon\"></i>
                </li>
            </ul>
        ";
        }
        // line 96
        yield "
        <ul class=\"navbar-nav ml-auto\">

            ";
        // line 100
        yield "            ";
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("IS_AUTHENTICATED_FULLY")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 101
            yield "                <li class=\"nav-item dropdown\">
                    <a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"navbarDropdown\" role=\"button\" data-bs-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
                        <i class=\"fas fa-user\"></i> ";
            // line 103
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 103), "getUsername", [], "method", false, false, false, 103), "html", null, true);
            yield "
                    </a>
                    <div class=\"dropdown-menu\" aria-labelledby=\"navbarDropdown\">
                        ";
            // line 106
            if ((CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 106) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 106), "getName", [], "method", false, false, false, 106))) {
                // line 107
                yield "                            <a class=\"dropdown-item disabled\" href=\"#\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 107), "getName", [], "method", false, false, false, 107), "html", null, true);
                yield "</a>
                        ";
            }
            // line 109
            yield "
                        <a class=\"dropdown-item d-none\" href=\"#\" id=\"notify_disable\">
                            <i class=\"fas fa-bell-slash fa-fw\"></i> Disable Notifications
                        </a>
                        <a class=\"dropdown-item d-none\" href=\"#\" id=\"notify_enable\">
                            <i class=\"fas fa-bell fa-fw\"></i> Enable Notifications
                        </a>

                        ";
            // line 117
            if ((array_key_exists("refresh", $context) && ($context["refresh"] ?? null))) {
                // line 118
                yield "                            <a class=\"dropdown-item\" href=\"#\" id=\"refresh-navitem\">
                                <i class=\"fas fa-sync-alt fa-fw\"></i>
                                <span id=\"refresh-toggle\">
                                    ";
                // line 121
                if ((($tmp = ($context["refresh_flag"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 122
                    yield "                                        Disable Refresh
                                    ";
                } else {
                    // line 124
                    yield "                                        Enable Refresh
                                    ";
                }
                // line 126
                yield "                                </span>
                                <span class=\"small text-muted\">(";
                // line 127
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "after", [], "any", false, false, false, 127), "html", null, true);
                yield "s)</span>
                            </a>
                        ";
            }
            // line 130
            yield "
                        <a class=\"dropdown-item d-none\" href=\"#\" id=\"keys_disable\">
                            <i class=\"fas fa-keyboard fa-fw\"></i> Disable keyboard shortcuts
                        </a>
                        <a class=\"dropdown-item d-none\" href=\"#\" id=\"keys_enable\">
                            <i class=\"fas fa-keyboard fa-fw\"></i> Enable keyboard shortcuts
                        </a>

                        <div class=\"dropdown\">
                            <div class=\"dropstart\">
                                <div class=\"dropdown-menu\" aria-labelledby=\"themeDropdown\">
                                    ";
            // line 141
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["editor_themes"] ?? null));
            foreach ($context['_seq'] as $context["theme"] => $context["config"]) {
                // line 142
                yield "                                        <a class=\"dropdown-item\" href=\"#\" data-editor-theme=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["theme"], "html", null, true);
                yield "\" onclick=\"applyEditorTheme('";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["theme"], "html", null, true);
                yield "', ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["config"], "external", [], "any", true, true, false, 142)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "external", [], "any", false, false, false, 142), false)) : (false)), "html", null, true);
                yield ")\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["config"], "name", [], "any", false, false, false, 142), "html", null, true);
                yield "</a>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['theme'], $context['config'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 144
            yield "                                </div>
                            </div>

                            <a
                                class=\"dropdown-item dropdown-toggle\"
                                href=\"#\"
                                data-editor-themes=\"";
            // line 150
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(json_encode(($context["editor_themes"] ?? null)), "html_attr");
            yield "\"
                                role=\"button\"
                                data-bs-toggle=\"dropdown\"
                                id=\"themeDropdown\">
                                <i class=\"fas fa-palette fa-fw\"></i> Change editor theme
                            </a>
                        </div>

                        <a class=\"dropdown-item\" href=\"";
            // line 158
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("logout");
            yield "\"><i class=\"fas fa-sign-out-alt fa-fw\"></i>Logout </a>
                    </div>
                </li>
            ";
        } else {
            // line 162
            yield "                <li class=\"nav-item\">
                    <a class=\"nav-link\" target=\"_top\" href=\"";
            // line 163
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
            yield "\"><i class=\"fas fa-sign-in-alt fa-fw\"></i> log in</a>
                </li>
            ";
        }
        // line 166
        yield "
            ";
        // line 167
        yield from $this->load("partials/menu_change_contest.html.twig", 167)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_contest"] ?? null), "contests" => ($context["current_contests"] ?? null), "change_path" => "jury_change_contest", "show_no_contest" => true]));
        // line 168
        yield "        </ul>
        ";
        // line 169
        yield from $this->load("partials/menu_countdown.html.twig", 169)->unwrap()->yield(CoreExtension::merge($context, ["contest" => ($context["current_contest"] ?? null)]));
        // line 170
        yield "    </div>
  </div>
</nav>
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/menu.html.twig";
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
        return array (  425 => 170,  423 => 169,  420 => 168,  418 => 167,  415 => 166,  409 => 163,  406 => 162,  399 => 158,  388 => 150,  380 => 144,  365 => 142,  361 => 141,  348 => 130,  342 => 127,  339 => 126,  335 => 124,  331 => 122,  329 => 121,  324 => 118,  322 => 117,  312 => 109,  306 => 107,  304 => 106,  298 => 103,  294 => 101,  291 => 100,  286 => 96,  278 => 90,  276 => 89,  272 => 87,  266 => 84,  263 => 83,  260 => 82,  250 => 79,  247 => 78,  245 => 77,  242 => 76,  232 => 73,  228 => 71,  215 => 65,  205 => 64,  195 => 61,  185 => 60,  173 => 53,  170 => 52,  168 => 51,  158 => 48,  155 => 47,  153 => 46,  150 => 45,  140 => 42,  137 => 41,  135 => 40,  132 => 39,  119 => 33,  109 => 30,  98 => 24,  95 => 23,  93 => 22,  90 => 21,  77 => 15,  74 => 14,  72 => 13,  66 => 10,  63 => 9,  61 => 8,  53 => 3,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/menu.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/menu.html.twig");
    }
}
