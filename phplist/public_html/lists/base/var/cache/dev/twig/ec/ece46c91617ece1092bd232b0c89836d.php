<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @RssFeed/items.html.twig */
class __TwigTemplate_b361dfff7364395130866fd6296699b8 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@RssFeed/items.html.twig"));

        // line 2
        yield "<ul class=\"rss-items\">
    ";
        // line 3
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["items"]) || array_key_exists("items", $context) ? $context["items"] : (function () { throw new RuntimeError('Variable "items" does not exist.', 3, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 4
            yield "        <li class=\"rss-item\">
            <a href=\"";
            // line 5
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, false, 5), "html", null, true);
            yield "\">";
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, false, 5), "html", null, true);
            yield "</a>
            <div class=\"rss-date\">";
            // line 6
            yield (string) $this->escaper->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "published", [], "any", false, false, false, 6), "Y-m-d H:i"), "html", null, true);
            yield "</div>
            <div class=\"rss-content\">";
            // line 7
            yield (string) CoreExtension::getAttribute($this->env, $this->source, $context["item"], "content", [], "any", false, false, false, 7);
            yield "</div>
        </li>
    ";
            $context['_iterated'] = true;
        }
        // line 9
        if (!$context['_iterated']) {
            // line 10
            yield "        <li>No items</li>
    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 12
        yield "</ul>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@RssFeed/items.html.twig";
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
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  88 => 12,  80 => 10,  78 => 9,  71 => 7,  67 => 6,  61 => 5,  58 => 4,  53 => 3,  50 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# Simple rendering of items list #}
<ul class=\"rss-items\">
    {% for item in items %}
        <li class=\"rss-item\">
            <a href=\"{{ item.url }}\">{{ item.title }}</a>
            <div class=\"rss-date\">{{ item.published|date(\x27Y-m-d H:i\x27) }}</div>
            <div class=\"rss-content\">{{ item.content|raw }}</div>
        </li>
    {% else %}
        <li>No items</li>
    {% endfor %}
</ul>
", "@RssFeed/items.html.twig", "/home/runner/work/phplist3/phplist3/public_html/lists/base/vendor/tatevikgr/rss-feed/src/Resources/views/items.html.twig");
    }
}
