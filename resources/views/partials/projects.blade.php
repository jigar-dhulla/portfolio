<section id="projects" class="section">
    <div class="section__number">03</div>
    <h2 class="section__title">Projects</h2>

    <div class="projects">
        <a class="project" href="https://dolocal.io" target="_blank" rel="noopener">
            <div class="project__head">
                <div>
                    <h3 class="project__title">DoLocal</h3>
                    <div class="project__link">dolocal.io&nbsp;&nearr;</div>
                </div>
                <span class="project__kind">DENSOU</span>
            </div>

            <p>
                DENSOU&rsquo;s main product, and the one I work on every day. It helps large brands with
                20 or more stores reach the customers near each store. I work on all of it, from the
                application to the AWS setup.
            </p>

            <div class="tag-row">
                <span class="tag tag-accent">PHP</span>
                @foreach (['PhalconPHP', 'Laravel', 'Docker', 'Python', 'React', 'AWS', 'Terraform'] as $tag)
                    <span class="tag tag-neutral">{{ $tag }}</span>
                @endforeach
            </div>
        </a>

        <a class="project" href="https://yaarpool.com" target="_blank" rel="noopener">
            <div class="project__head">
                <div>
                    <h3 class="project__title">YaarPool</h3>
                    <div class="project__link">yaarpool.com&nbsp;&nearr;</div>
                </div>
                <span class="project__kind is-accent">In beta</span>
            </div>

            <p>
                A ridesharing app for office commutes, with car and bike pooling. I think of it as a
                community, not just an app. The Android beta is live in Pune and Mumbai, and the iOS
                beta is on TestFlight.
            </p>

            <div class="tag-row">
                <span class="tag tag-accent">NativePHP</span>
                @foreach (['Laravel', 'Android', 'iOS'] as $tag)
                    <span class="tag tag-neutral">{{ $tag }}</span>
                @endforeach
            </div>
        </a>

        {{-- A div, not a link: the card holds two links. The site link stretches over the card. --}}
        <div class="project">
            <div class="project__head">
                <div>
                    <h3 class="project__title">Personal Bots</h3>
                    <div class="project__link">
                        <a class="project__cover" href="https://bots.jigardhulla.dev" target="_blank" rel="noopener">bots.jigardhulla.dev&nbsp;&nearr;</a>
                        &middot;
                        <a class="project__repo" href="https://github.com/jigar-dhulla/personal-bots" target="_blank" rel="noopener">source on GitHub&nbsp;&nearr;</a>
                    </div>
                </div>
                <span class="project__kind is-accent">Side project</span>
            </div>

            <p>
                A collection of small bots I build for myself to automate everyday tasks.
            </p>

            <div class="tag-row">
                <span class="tag tag-accent">Side project</span>
                @foreach (['Laravel', 'Docker'] as $tag)
                    <span class="tag tag-neutral">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    </div>
</section>
