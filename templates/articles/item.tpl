{extends file="layout.tpl"}

{block name="title"}{$article->getTitle()|escape}{/block}

{block name="content"}
    <article class="article">
        <header class="article__header">
            <div class="article__meta">
                <time class="article__date" datetime="{$article->getCreatedAt()->format('Y-m-d')}">
                    {$article->getCreatedAt()->format('M j, Y')}
                </time>

                {if $article->getCategories()}
                    <span class="article__categories">
                        {foreach $article->getCategories() as $category}
                            <a class="article__category" href="/categories/{$category->getId()}">{$category->getName()|escape}</a>{if !$category@last}, {/if}
                        {/foreach}
                    </span>
                {/if}
            </div>

            <h1 class="article__title">{$article->getTitle()|escape}</h1>

            <p class="article__description">{$article->getDescription()|escape}</p>
        </header>

        <img class="article__image"
             src="data:image/jpeg;base64,{$article->getImage()|escape}"
             alt="{$article->getTitle()|escape}">

        <div class="article__text">
            {$article->getText()|escape|nl2br}
        </div>

        {if $similar_articles}
            <section class="article__similar">
                <h2 class="article__similar-title">Similar articles</h2>

                <div class="article__similar-grid">
                    {foreach $similar_articles as $similar}
                        <article class="article-card">
                            <a class="article-card__image-link" href="/articles/{$similar->getId()}">
                                <img class="article-card__image"
                                     src="data:image/jpeg;base64,{$similar->getImage()|escape}"
                                     alt="{$similar->getTitle()|escape}">
                            </a>

                            <time class="article-card__date" datetime="{$similar->getCreatedAt()->format('Y-m-d')}">
                                {$similar->getCreatedAt()->format('M j, Y')}
                            </time>

                            <h3 class="article-card__title">
                                <a href="/articles/{$similar->getId()}">{$similar->getTitle()|escape}</a>
                            </h3>

                            <p class="article-card__description">{$similar->getDescription()|escape}</p>

                            <a class="article-card__link" href="/articles/{$similar->getId()}">Continue Reading</a>
                        </article>
                    {/foreach}
                </div>
            </section>
        {/if}

        <footer class="article__footer">
            <span class="article__views">{$article->getViews()} views</span>
            <a class="article__back" href="/categories">Back to all categories</a>
        </footer>
    </article>
{/block}
