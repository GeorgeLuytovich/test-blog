<ul>
{foreach $categories as $category}
    <li>
        <a href="/categories/{$category->getId()}">{$category->getName()|escape}</a>
    </li>
    {foreachelse}
    <li>Список пуст</li>
{/foreach}
</ul>