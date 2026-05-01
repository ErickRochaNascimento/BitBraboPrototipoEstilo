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

/* public/scoreboard.html.twig */
class __TwigTemplate_e18ecd545e599758a032bda0bb798f58 extends Template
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
            'content' => [$this, 'block_content'],
            'extrafooter' => [$this, 'block_extrafooter'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "public/base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "public/scoreboard.html.twig"));

        $this->parent = $this->load("public/base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Scoreboard ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "shortname", [], "any", true, true, false, 3)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "shortname", [], "any", false, false, false, 3), "")) : ("")), "html", null, true);
        yield " - ";
        yield from $this->yieldParentBlock("title", $context, $blocks);
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 5
        yield "    ";
        if (array_key_exists("contest", $context)) {
            // line 6
            yield "        ";
            $context["contestId"] = CoreExtension::getAttribute($this->env, $this->source, ($context["contest"] ?? null), "externalid", [], "any", false, false, false, 6);
            // line 7
            yield "        ";
            if ((($tmp = ($context["contestId"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 8
                yield "            ";
                $context["bannerImage"] = $this->env->getFilter('assetPath')->getCallable()(($context["contestId"] ?? null), "contest");
                // line 9
                yield "        ";
            }
            // line 10
            yield "    ";
        }
        // line 11
        yield "    ";
        if (( !array_key_exists("bannerImage", $context) ||  !($context["bannerImage"] ?? null))) {
            // line 12
            yield "        ";
            $context["bannerImage"] = $this->env->getFunction('globalBannerAssetPath')->getCallable()();
            // line 13
            yield "    ";
        }
        // line 14
        yield "    ";
        if ((($tmp = ($context["bannerImage"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 15
            yield "        <img class=\"banner mt-2\" src=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl(($context["bannerImage"] ?? null)), "html", null, true);
            yield "\" alt=\"Banner\">
    ";
        }
        // line 17
        yield "
    <div data-ajax-refresh-target data-ajax-refresh-after=\"initializeScoreboard\" class=\"mt-3\">
        ";
        // line 19
        yield from $this->load("partials/scoreboard.html.twig", 19)->unwrap()->yield(CoreExtension::merge($context, ["jury" => false, "public" => true]));
        // line 20
        yield "    </div>

    <div data-submissions-modal>
        ";
        // line 23
        yield from $this->load("public/team_submissions_modal.html.twig", 23)->unwrap()->yield($context);
        // line 24
        yield "    </div>
    ";
        // line 25
        yield from $this->load("public/partials/submission_list_template.html.twig", 25)->unwrap()->yield($context);
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_extrafooter(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extrafooter"));

        // line 29
        yield "    <script>
        initFavouriteTeams();
        pinScoreheader();
        initScoreboardSubmissions();

        ";
        // line 34
        if ((($context["static"] ?? null) && array_key_exists("refresh", $context))) {
            // line 35
            yield "        function disableRefreshOnModal() {
            \$('.modal')
                .on('show.bs.modal', function () {
                    disableRefresh(";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "ajax", [], "any", true, true, false, 38)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "ajax", [], "any", false, false, false, 38), 0)) : (0)), "html", null, true);
            yield ");
                })
                .on('hidden.bs.modal', function () {
                    enableRefresh('";
            // line 41
            yield CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "url", [], "any", false, false, false, 41);
            yield "', ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "after", [], "any", false, false, false, 41), "html", null, true);
            yield ", ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "ajax", [], "any", true, true, false, 41)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "ajax", [], "any", false, false, false, 41), 0)) : (0)), "html", null, true);
            yield ");
                });
        }
        ";
        }
        // line 45
        yield "
        var scoreboardUrl = '";
        // line 46
        yield (((CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "url", [], "any", true, true, false, 46) &&  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "url", [], "any", false, false, false, 46)))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["refresh"] ?? null), "url", [], "any", false, false, false, 46), "html", null, true)) : (null));
        yield "';

        \$(function () {
            window.initializeScoreboard = function () {
                var \$newProgress = \$('[data-ajax-refresh-target] > .d-none > [data-progress-bar]');
                if (\$newProgress.length) {
                    var \$oldProgress = \$('body > [data-progress-bar]');
                    \$oldProgress.html(\$newProgress.children());
                    \$newProgress.parent().remove();
                }

                initFavouriteTeams();
                pinScoreheader();
                ";
        // line 59
        if ((($context["static"] ?? null) && array_key_exists("refresh", $context))) {
            // line 60
            yield "                disableRefreshOnModal();
                ";
        }
        // line 62
        yield "                resizeMobileTeamNamesAndProblemBadges();
                initScoreboardSubmissions();
            };

            ";
        // line 66
        if ((($context["static"] ?? null) && array_key_exists("refresh", $context))) {
            // line 67
            yield "            disableRefreshOnModal();
            ";
        }
        // line 69
        yield "        });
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
        return "public/scoreboard.html.twig";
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
        return array (  227 => 69,  223 => 67,  221 => 66,  215 => 62,  211 => 60,  209 => 59,  193 => 46,  190 => 45,  179 => 41,  173 => 38,  168 => 35,  166 => 34,  159 => 29,  149 => 28,  141 => 25,  138 => 24,  136 => 23,  131 => 20,  129 => 19,  125 => 17,  119 => 15,  116 => 14,  113 => 13,  110 => 12,  107 => 11,  104 => 10,  101 => 9,  98 => 8,  95 => 7,  92 => 6,  89 => 5,  79 => 4,  59 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "public/scoreboard.html.twig", "/opt/domjudge/domserver/webapp/templates/public/scoreboard.html.twig");
    }
}
