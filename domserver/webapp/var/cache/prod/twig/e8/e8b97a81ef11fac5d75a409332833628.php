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

/* jury/partials/rejudge_form.html.twig */
class __TwigTemplate_b34db34d74618ffd09a7f95d08a6d051 extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "jury/partials/rejudge_form.html.twig"));

        // line 2
        yield "
";
        // line 3
        $context["buttonText"] = ((("Rejudge all for " . ($context["table"] ?? null)) . " ") . ($context["id"] ?? null));
        // line 4
        $context["questionText"] = (("Rejudge all submissions for this " . ($context["table"] ?? null)) . "?");
        // line 5
        $context["buttonDisabled"] = false;
        // line 6
        $context["isRestart"] = false;
        // line 7
        if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 8
            yield "    ";
            $context["includeAllButton"] = true;
        } else {
            // line 10
            yield "    ";
            $context["includeAllButton"] = false;
        }
        // line 12
        if ((($tmp =  !array_key_exists("buttonClass", $context)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 13
            yield "    ";
            $context["buttonClass"] = "btn-outline-primary btn-sm";
        }
        // line 15
        yield "
";
        // line 16
        if ((((($context["table"] ?? null) == "submission") && array_key_exists("submission", $context)) && array_key_exists("judgings", $context))) {
            // line 17
            yield "    ";
            $context["buttonText"] = "Rejudge this submission";
            // line 18
            yield "    ";
            $context["questionText"] = (("Rejudge submission s" . ($context["id"] ?? null)) . "?");
            // line 19
            yield "    ";
            $context["includeAllButton"] = false;
            // line 20
            yield "    ";
            // line 21
            yield "    ";
            $context["validResult"] = false;
            // line 22
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["judgings"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["judging"]) {
                // line 23
                yield "        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["judging"], "valid", [], "any", false, false, false, 23)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 24
                    yield "            ";
                    $context["validResult"] = CoreExtension::getAttribute($this->env, $this->source, $context["judging"], "result", [], "any", false, false, false, 24);
                    // line 25
                    yield "        ";
                }
                // line 26
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['judging'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 27
            yield "
    ";
            // line 28
            if ((($tmp = $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 29
                yield "        ";
                if ((($tmp =  !($context["validResult"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 30
                    yield "            ";
                    $context["questionText"] = (("Restart judging of PENDING submission s" . ($context["id"] ?? null)) . ", are you sure?");
                    // line 31
                    yield "            ";
                    $context["buttonText"] = "Restart judging";
                    // line 32
                    yield "            ";
                    $context["isRestart"] = true;
                    // line 33
                    yield "        ";
                } elseif ((($context["validResult"] ?? null) == "correct")) {
                    // line 34
                    yield "            ";
                    $context["questionText"] = (("Rejudge CORRECT submission s" . ($context["id"] ?? null)) . ", are you sure?");
                    // line 35
                    yield "        ";
                }
                // line 36
                yield "    ";
            } else {
                // line 37
                yield "        ";
                if (( !($context["validResult"] ?? null) || (($context["validResult"] ?? null) == "correct"))) {
                    // line 38
                    yield "            ";
                    $context["buttonDisabled"] = true;
                    // line 39
                    yield "        ";
                }
                // line 40
                yield "    ";
            }
        }
        // line 42
        yield "
<button type=\"button\" class=\"btn ";
        // line 43
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["buttonClass"] ?? null), "html", null, true);
        yield "\" data-bs-toggle=\"modal\" data-bs-target=\"#rejudge-modal\">
    <i class=\"fas fa-sync\"></i> Rejudge
</button>

<!-- Modal -->
<div class=\"modal fade\" id=\"rejudge-modal\" tabindex=\"-1\" role=\"dialog\" aria-hidden=\"true\">
    <div class=\"modal-dialog\" role=\"document\">
        <div class=\"modal-content\">
            <div class=\"modal-header\">
                <h5 class=\"modal-title\">";
        // line 52
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["buttonText"] ?? null), "html", null, true);
        yield "</h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\" aria-label=\"Close\"></button>
            </div>
            <form action=\"";
        // line 55
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("jury_create_rejudge");
        yield "\" method=\"post\">
                <div class=\"modal-body\">
                    <input type=\"hidden\" name=\"table\" value=\"";
        // line 57
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["table"] ?? null), "html", null, true);
        yield "\"/>
                    <input type=\"hidden\" name=\"id\" value=\"";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["id"] ?? null), "html", null, true);
        yield "\"/>";
        // line 59
        if ((($tmp = ($context["includeAllButton"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 60
            yield "
                        <div class=\"form-check\">
                            <label class=\"form-check-label\" for=\"include_all\">Include pending/correct
                                submissions</label>
                            <input type=\"checkbox\" class=\"form-check-input\" id=\"include_all\" name=\"include_all\">
                        </div>";
        }
        // line 67
        yield "
                    ";
        // line 68
        if ((($tmp = ($context["isRestart"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 69
            yield "                        <input type=\"hidden\" id=\"auto_apply\" name=\"auto_apply\" value=\"1\">
                        <input type=\"hidden\" name=\"repeat\" id=\"repeat\" value=\"1\">
                        <input type=\"hidden\" name=\"reason\" id=\"reason\" value=\"\">
                    ";
        } else {
            // line 73
            yield "                    <div class=\"form-check mb-3\">
                        <label class=\"form-check-label\" for=\"auto_apply\">Automatically apply judging(s) when ready</label>
                        <input type=\"checkbox\" class=\"form-check-input\" id=\"auto_apply\" name=\"auto_apply\">
                    </div>
                    <div id=\"rejudge-repeat\" class=\"mb-3\">
                        <label for=\"repeat\">Number of times to repeat this rejudging</label>
                        <input type=\"number\" class=\"form-control\" name=\"repeat\" id=\"repeat\" value=\"1\" min=\"1\" max=\"999\" step=\"1\">
                    </div>
                    <div id=\"rejudge-reason\" class=\"mb-3\">
                        <label for=\"reason\">Reason</label>
                        <input type=\"text\" class=\"form-control\" name=\"reason\" id=\"reason\" maxlength=\"255\">
                    </div>
                    <div id=\"rejudge-priority\" class=\"mb-3\">
                        <label for=\"priority\">Priority</label>
                        <select class=\"form-control\" name=\"priority\" id=\"priority\">
                            <option value=\"low\">low</option>
                            <option value=\"default\" selected>default</option>
                            <option value=\"high\">high</option>
                        </select>
                    </div>
                    <div id=\"rejudge-overshoot\" class=\"mb-3\">
                        <label for=\"overshoot\">Additional grace time (in s)</label>
                        <input type=\"number\" class=\"form-control\" name=\"overshoot\" id=\"overshoot\" value=\"0\" min=\"0\" max=\"999\" step=\"1\">
                    </div>
                    ";
        }
        // line 98
        yield "                </div>
                <div class=\"modal-footer\">
                    <button type=\"button\" class=\"btn btn-secondary\" data-bs-dismiss=\"modal\">Cancel</button>
                    <input type=\"submit\" value=\"";
        // line 101
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["buttonText"] ?? null), "html", null, true);
        yield "\" class=\"btn btn-primary\">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    \$(function () {
        \$('#full_rejudge').on('change', function () {
            if (\$(this).is(':checked')) {
                \$('#rejudge-reason').removeClass('d-none');
            } else {
                \$('#rejudge-reason').addClass('d-none');
            }
        });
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
        return "jury/partials/rejudge_form.html.twig";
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
        return array (  239 => 101,  234 => 98,  207 => 73,  201 => 69,  199 => 68,  196 => 67,  188 => 60,  186 => 59,  183 => 58,  179 => 57,  174 => 55,  168 => 52,  156 => 43,  153 => 42,  149 => 40,  146 => 39,  143 => 38,  140 => 37,  137 => 36,  134 => 35,  131 => 34,  128 => 33,  125 => 32,  122 => 31,  119 => 30,  116 => 29,  114 => 28,  111 => 27,  105 => 26,  102 => 25,  99 => 24,  96 => 23,  91 => 22,  88 => 21,  86 => 20,  83 => 19,  80 => 18,  77 => 17,  75 => 16,  72 => 15,  68 => 13,  66 => 12,  62 => 10,  58 => 8,  56 => 7,  54 => 6,  52 => 5,  50 => 4,  48 => 3,  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "jury/partials/rejudge_form.html.twig", "/opt/domjudge/domserver/webapp/templates/jury/partials/rejudge_form.html.twig");
    }
}
