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

/* public/partials/submission_list_template.html.twig */
class __TwigTemplate_2e6c312e410a277bf60be6c51665016c extends Template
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
        $__internal_b91a4435ea3baf1e2b6bfda56133dace->enter($__internal_b91a4435ea3baf1e2b6bfda56133dace_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "public/partials/submission_list_template.html.twig"));

        // line 2
        yield "<script type=\"text/template\" id=\"empty-submission-list\">
    <div class=\"alert alert-warning\">No submissions</div>
</script>
<script type=\"text/template\" id=\"submission-list\">
    <table
        class=\"data-table table table-hover table-striped table-sm submissions-table\">
        <thead class=\"thead-light\">
        <tr>
            <th scope=\"col\">time</th>
            <th scope=\"col\">language</th>
            <th scope=\"col\">result</th>
        </tr>
        </thead>
        <tbody data-submission-list>
        </tbody>
    </table>
</script>
<script type=\"text/template\" id=\"submission-list-item\">
    <tr>
        <td data-time></td>
        <td class=\"langid\" data-language-id></td>
        <td data-verdict></td>
    </tr>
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
        return "public/partials/submission_list_template.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  45 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "public/partials/submission_list_template.html.twig", "/opt/domjudge/domserver/webapp/templates/public/partials/submission_list_template.html.twig");
    }
}
