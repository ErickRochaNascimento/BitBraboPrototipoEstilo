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

/* security/login.html.twig */
class __TwigTemplate_2b9b20e05feb382697632db08b72c525 extends Template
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
            'messages' => [$this, 'block_messages'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "security/login.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "DOMjudge Login";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_extrahead(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "extrahead"));

        // line 6
        yield "    <link rel=\"stylesheet\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("style_login.css"), "html", null, true);
        yield "\">
";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_messages(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "messages"));

        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    // line 10
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_b91a4435ea3baf1e2b6bfda56133dace = $this->extensions["Sentry\\SentryBundle\\Tracing\\Twig\\TwigTracingExtension"];
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 11
        yield "<main>
    ";
        // line 12
        $context["hasaltmethods"] = ((CoreExtension::inFilter("xheaders",         // line 13
($context["allowed_authmethods"] ?? null)) && ($context["auth_xheaders_present"] ?? null)) || (CoreExtension::inFilter("ipaddress",         // line 14
($context["allowed_authmethods"] ?? null)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["auth_ipaddress_users"] ?? null)) > 0)));
        // line 15
        yield "    ";
        $context["showregular"] = ( !($context["hasaltmethods"] ?? null) || ($context["error"] ?? null));
        // line 16
        yield "
    <div class=\"form-signin\" id=\"loginform\">
        <img class=\"mb-4\" src=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("images/DOMjudgelogo.svg"), "html", null, true);
        yield "\" alt=\"DOMjudge\" width=\"72\">
        ";
        // line 19
        yield from $this->load("partials/messages.html.twig", 19)->unwrap()->yield($context);
        // line 20
        yield "        ";
        if ((($tmp =  !(null === CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 20))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "            ";
            $context["message"] = (("You are currently automatically logged in as " . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["app"] ?? null), "user", [], "any", false, false, false, 21), "username", [], "any", false, false, false, 21)) . ".
Use the form below to change login.");
            // line 23
            yield "            ";
            yield from $this->load("partials/alert.html.twig", 23)->unwrap()->yield(CoreExtension::merge($context, ["type" => "success"]));
            // line 24
            yield "        ";
        }
        // line 25
        yield "
        <br class=\"clearfix\">

        ";
        // line 28
        if ((($tmp = ($context["hasaltmethods"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "            <div class=\"additional-logins me-2\">
                <a class=\"float-end text-muted\" href=\"#\" title=\"more auth methods\"
                   onclick=\"collapse('.regularLoginform'); return false;\" role=\"button\">
                    <i class=\"fas fa-user-ninja\"></i>
                </a>
                ";
            // line 34
            if ((CoreExtension::inFilter("xheaders", ($context["allowed_authmethods"] ?? null)) && ($context["auth_xheaders_present"] ?? null))) {
                // line 35
                yield "                    <h1 class=\"h3 mb-3 fw-normal\">Preconfigured Sign In</h1>
                    <form action=\"";
                // line 36
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
                yield "\" method=\"post\">
                        <input type=\"hidden\" name=\"_csrf_token\"
                               value=\"";
                // line 38
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
                yield "\">
                        <input type=\"hidden\" name=\"_username\" value=\"__INVALID__\">
                        <div class=\"login-content\">
                            <p>
                                You can log in using credentials that have been configured by your
                                administrator.
                            </p>
                        </div>
                        <button class=\"mt-auto btn btn-lg btn-success w-100\" type=\"submit\"
                                name=\"loginmethod\" value=\"xheaders\">
                            Log in using computer credentials
                        </button>
                    </form>
                    <script>
                        \$(function () {
                            \$('button[name=loginmethod]').focus();
                        });
                    </script>
                ";
            }
            // line 57
            yield "
                ";
            // line 58
            if ((CoreExtension::inFilter("ipaddress", ($context["allowed_authmethods"] ?? null)) && (Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["auth_ipaddress_users"] ?? null)) > 0))) {
                // line 59
                yield "                    <h1 class=\"h3 mb-3 fw-normal\">Sign in with IP</h1>
                    <form action=\"";
                // line 60
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
                yield "\" method=\"post\">
                        <input type=\"hidden\" name=\"_csrf_token\"
                               value=\"";
                // line 62
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
                yield "\">
                        <input type=\"hidden\" name=\"loginmethod\" value=\"ipaddress\">
                        <div class=\"login-content\">
                            <p>
                                You can log in automatically to an account based on your IP Address.
                                ";
                // line 67
                if ((($context["auth_ipaddress_users"] ?? null) == 1)) {
                    yield "The accounts associated with your IP are shown below.
                                ";
                } else {
                    // line 68
                    yield "The account associated with your IP is shown below.";
                }
                // line 69
                yield "                            </p>
                        </div>

                        ";
                // line 72
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(($context["auth_ipaddress_users"] ?? null));
                foreach ($context['_seq'] as $context["_key"] => $context["u"]) {
                    // line 73
                    yield "                            <button class=\"btn btn-lg btn-success w-100\" type=\"submit\"
                                    name=\"_username\" value=\"";
                    // line 74
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["u"], "username", [], "any", false, false, false, 74), "html", null, true);
                    yield "\">
                                Log in as ";
                    // line 75
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["u"], "username", [], "any", false, false, false, 75), "html", null, true);
                    yield "
                            </button>
                        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['u'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 78
                yield "                    </form>
                    <script>
                        \$(function () {
                            \$('button[name=_username]:first').focus();
                        });
                    </script>
                ";
            }
            // line 85
            yield "            </div>

            <div class=\"vertical-line regularLoginform";
            // line 87
            if ((($tmp =  !($context["showregular"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " d-none";
            }
            yield "\"></div>
        ";
        }
        // line 89
        yield "
        <div class=\"main-login ms-2 regularLoginform ";
        // line 90
        if ((($tmp =  !($context["showregular"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " d-none";
        }
        yield "\">
            <h1 class=\"h3 mb-3 fw-normal\">Please sign in</h1>
            <form action=\"";
        // line 92
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
        yield "\" method=\"post\">
                <input type=\"hidden\" name=\"_csrf_token\" value=\"";
        // line 93
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("authenticate"), "html", null, true);
        yield "\">
                <div class=\"login-content\">
                    ";
        // line 95
        if ((($tmp = ($context["error"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 96
            yield "                        <div class=\"alert alert-danger\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["error"] ?? null), "messageKey", [], "any", false, false, false, 96), "html", null, true);
            yield "</div>
                    ";
        }
        // line 98
        yield "
                    <div class=\"form-floating\">
                        <input type=\"text\" id=\"username\" name=\"_username\" class=\"form-control\"
                               placeholder=\"Username\" required autofocus>
                        <label for=\"username\">Username</label>
                    </div>
                    <div class=\"form-floating\">
                        <input type=\"password\" id=\"inputPassword\" name=\"_password\"
                               class=\"form-control\" spellcheck=\"false\"
                               placeholder=\"Password\" required autocomplete=\"current-password\">
                        <label for=\"inputPassword\">Password</label>
                    </div>
                </div>
                <button class=\"btn btn-lg btn-primary w-100\" type=\"submit\">Sign in</button>
                ";
        // line 112
        if ((($tmp = ($context["allow_registration"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 113
            yield "                    <div class=\"mt-3\">
                        Don't have an account?<br/>
                        <a href=\"";
            // line 115
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("register");
            yield "\">Register now</a>.
                    </div>
                ";
        }
        // line 118
        yield "            </form>
        </div>

        <p class=\"mt-5 mb-3 small text-muted\" id=\"dj_version\">DOMjudge ";
        // line 121
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["DOMJUDGE_VERSION"] ?? null), "html", null, true);
        yield "</p>
    </div>
</main>

";
        
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->leave($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "security/login.html.twig";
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
        return array (  337 => 121,  332 => 118,  326 => 115,  322 => 113,  320 => 112,  304 => 98,  298 => 96,  296 => 95,  291 => 93,  287 => 92,  280 => 90,  277 => 89,  270 => 87,  266 => 85,  257 => 78,  248 => 75,  244 => 74,  241 => 73,  237 => 72,  232 => 69,  229 => 68,  224 => 67,  216 => 62,  211 => 60,  208 => 59,  206 => 58,  203 => 57,  181 => 38,  176 => 36,  173 => 35,  171 => 34,  164 => 29,  162 => 28,  157 => 25,  154 => 24,  151 => 23,  147 => 21,  144 => 20,  142 => 19,  138 => 18,  134 => 16,  131 => 15,  129 => 14,  128 => 13,  127 => 12,  124 => 11,  114 => 10,  98 => 9,  87 => 6,  77 => 5,  60 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "security/login.html.twig", "/opt/domjudge/domserver/webapp/templates/security/login.html.twig");
    }
}
