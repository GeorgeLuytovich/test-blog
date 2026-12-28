{extends file="layout.tpl"}

{block name="content"}
    {foreach $categories as $category}
        <section class="category">
            <div class="category__header">
                <h2 class="category__title">{$category->getName()|escape}</h2>
                <a class="category__link" href="/categories/{$category->getId()}">View All ({$category->getArticlesCount()})</a>
            </div>

            {if $category->getArticles()}
                <div class="category__articles">
                    {foreach $category->getArticles() as $article}
                        <article class="article-card">
                            <a class="article-card__image-link" href="/articles/{$article->getId()}">
                                <img class="article-card__image"
                                     src="data:image/jpeg;base64,{$article->getImage()|escape}"
                                     alt="{$article->getTitle()|escape}">
                            </a>

                            <time class="article-card__date" datetime="{$article->getCreatedAt()->format('Y-m-d')}">
                                {$article->getCreatedAt()->format('M j, Y')}
                            </time>

                            <h3 class="article-card__title">
                                <a href="/articles/{$article->getId()}">{$article->getTitle()|escape}</a>
                            </h3>

                            <p class="article-card__description">{$article->getDescription()|escape}</p>

                            <a class="article-card__link" href="/articles/{$article->getId()}">Continue Reading</a>
                        </article>
                    {/foreach}
                </div>
            {else}
                <p class="category__empty">No articles yet.</p>
            {/if}
        </section>
    {foreachelse}
        <p class="category__empty">Categories not found.</p>
    {/foreach}
{/block}