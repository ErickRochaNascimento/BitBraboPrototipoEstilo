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

/* jury/user.html.twig */
class __TwigTemplate_ddf48ea82fb4ab1d6586a40f38b664ea extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/user.html.twig"));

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

        yield "User ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userid", [], "any", false, false, false, 4), "html", null, true);
        yield " - ";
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
        // line 9
        yield $this->env->getRuntime('Knp\Bundle\PaginatorBundle\Twig\Extension\PaginationRuntime')->rel_links($this->env, ($context["submissions"] ?? null));
        yield "
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 12
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 13
        yield "
    <h1>User ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "name", [], "any", false, false, false, 14), "html", null, true);
        yield "</h1>

    <div class=\"row\">
        <div class=\"col-lg-4\">
            <table class=\"table table-sm table-striped\">
                <tr>
                    <th>ID</th>
                    <td>";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userid", [], "any", false, false, false, 21), "html", null, true);
        yield "</td>
                </tr>
                <tr>
                    <th>External ID</th>
                    <td>";
        // line 25
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "externalid", [], "any", false, false, false, 25), "html", null, true);
        yield "</td>
                </tr>
                <tr>
                    <th>Login</th>
                    <td class=\"teamid\">";
        // line 29
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "username", [], "any", false, false, false, 29), "html", null, true);
        yield "</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>
                        ";
        // line 34
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "email", [], "any", false, false, false, 34)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "                            <a href=\"mailto:";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "email", [], "any", false, false, false, 35), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "email", [], "any", false, false, false, 35), "html", null, true);
            yield "</a>
                        ";
        } else {
            // line 37
            yield "                            -
                        ";
        }
        // line 39
        yield "                    </td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td>
                        ";
        // line 44
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "password", [], "any", false, false, false, 44)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 45
            yield "                            Set
                        ";
        } else {
            // line 47
            yield "                            Not set
                        ";
        }
        // line 49
        yield "                    </td>
                </tr>
                <tr>
                    <th>IP address</th>
                    <td>
                        ";
        // line 54
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "ipAddress", [], "any", false, false, false, 54)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 55
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "ipAddress", [], "any", false, false, false, 55), "html", null, true);
            yield "
                        ";
        } else {
            // line 57
            yield "                            -
                        ";
        }
        // line 59
        yield "                    </td>
                </tr>
                <tr>
                    <th>Enabled</th>
                    <td>
                        ";
        // line 64
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(App\Twig\TwigExtension::printYesNo(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "enabled", [], "any", false, false, false, 64)), "html", null, true);
        yield "
                    </td>
                </tr>
                <tr>
                    <th>Roles</th>
                    <td>
                        ";
        // line 70
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userRoles", [], "any", false, false, false, 70));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["role"]) {
            // line 71
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["role"], "description", [], "any", false, false, false, 71), "html", null, true);
            yield "<br>
                        ";
            $context['_iterated'] = true;
        }
        // line 72
        if (!$context['_iterated']) {
            // line 73
            yield "                            No roles assigned
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['role'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 75
        yield "                    </td>
                </tr>
                <tr>
                    <th>Team</th>
                    ";
        // line 79
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "team", [], "any", false, false, false, 79)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 80
            yield "                        <td class=\"teamid\">
                            <a href=\"";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_team", ["teamId" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "team", [], "any", false, false, false, 81), "teamid", [], "any", false, false, false, 81)]), "html", null, true);
            yield "\">
                                ";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "team", [], "any", false, false, false, 82), "effectiveName", [], "any", false, false, false, 82), "html", null, true);
            yield " ";
            yield $this->extensions['App\Twig\TwigExtension']->entityIdBadge(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "team", [], "any", false, false, false, 82), "t");
            yield "
                            </a>
                        </td>
                    ";
        } else {
            // line 86
            yield "                        <td>-</td>
                    ";
        }
        // line 88
        yield "                </tr>
            </table>
        </div>

        <div class=\"col-lg-4\">
            <table class=\"table table-sm table-striped\">
                <tr>
                    <th>First login</th>
                    <td>
                        ";
        // line 97
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "firstLogin", [], "any", false, false, false, 97)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 98
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "firstLogin", [], "any", false, false, false, 98), "D d M Y H:i:s T"), "html", null, true);
            yield "
                        ";
        } else {
            // line 100
            yield "                            -
                        ";
        }
        // line 102
        yield "                    </td>
                </tr>
                <tr>
                    <th>Last login</th>
                    <td>
                        ";
        // line 107
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastLogin", [], "any", false, false, false, 107)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 108
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastLogin", [], "any", false, false, false, 108), "D d M Y H:i:s T"), "html", null, true);
            yield "
                        ";
        } else {
            // line 110
            yield "                            -
                        ";
        }
        // line 112
        yield "                    </td>
                </tr>
                <tr>
                    <th>Last API login</th>
                    <td>
                        ";
        // line 117
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastApiLogin", [], "any", false, false, false, 117)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 118
            yield "                            ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['App\Twig\TwigExtension']->printtime(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastApiLogin", [], "any", false, false, false, 118), "D d M Y H:i:s T"), "html", null, true);
            yield "
                        ";
        } else {
            // line 120
            yield "                            -
                        ";
        }
        // line 122
        yield "                    </td>
                </tr>
                <tr>
                    <th>Last IP</th>
                    <td>
                        ";
        // line 127
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastIpAddress", [], "any", false, false, false, 127)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 128
            yield "                            ";
            yield $this->extensions['App\Twig\TwigExtension']->printHost(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "lastIpAddress", [], "any", false, false, false, 128), true);
            yield "
                        ";
        } else {
            // line 130
            yield "                            -
                        ";
        }
        // line 132
        yield "                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class=\"button-row\">";
        // line 139
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 140
            yield $this->extensions['App\Twig\TwigExtension']->button($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_user_edit", ["userId" => CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userid", [], "any", false, false, false, 140)]), "Edit", "primary", "edit");
            yield "
            ";
            // line 141
            yield $this->extensions['App\Twig\TwigExtension']->button($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_user_delete", ["userId" => CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userid", [], "any", false, false, false, 141)]), "Delete", "danger", "trash-alt", true);
            yield "
        ";
        }
        // line 143
        yield "        ";
        yield from $this->load("jury/partials/rejudge_form.html.twig", 143)->unwrap()->yield(CoreExtension::merge($context, ["table" => "user", "id" => CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "userid", [], "any", false, false, false, 143), "buttonClass" => "btn-secondary"]));
        // line 144
        yield "    </div>

    <h2>Submissions for ";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["user"] ?? null), "name", [], "any", false, false, false, 146), "html", null, true);
        yield "</h2>

    <div data-ajax-refresh-target>";
        // line 149
        yield from $this->load("jury/partials/submission_list.html.twig", 149)->unwrap()->yield(CoreExtension::merge($context, ["showTestcases" => false]));
        // line 150
        yield "    </div>

";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "jury/user.html.twig";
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
        return array (  384 => 150,  382 => 149,  377 => 146,  373 => 144,  370 => 143,  365 => 141,  361 => 140,  359 => 139,  351 => 132,  347 => 130,  341 => 128,  339 => 127,  332 => 122,  328 => 120,  322 => 118,  320 => 117,  313 => 112,  309 => 110,  303 => 108,  301 => 107,  294 => 102,  290 => 100,  284 => 98,  282 => 97,  271 => 88,  267 => 86,  258 => 82,  254 => 81,  251 => 80,  249 => 79,  243 => 75,  236 => 73,  234 => 72,  227 => 71,  222 => 70,  213 => 64,  206 => 59,  202 => 57,  196 => 55,  194 => 54,  187 => 49,  183 => 47,  179 => 45,  177 => 44,  170 => 39,  166 => 37,  158 => 35,  156 => 34,  148 => 29,  141 => 25,  134 => 21,  124 => 14,  121 => 13,  111 => 12,  101 => 9,  97 => 8,  92 => 7,  82 => 6,  62 => 4,  54 => 1,  52 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/user.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/user.html.twig");
    }
}
