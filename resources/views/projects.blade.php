<x-page title="Projects - Jigar Dhulla"
        description="Projects Jigar Dhulla works on: DoLocal, a DENSOU product for large brands, and YaarPool, a ridesharing app for office commutes.">
    <section class="section">
        <h1 class="section__title">Projects</h1>

        <div class="projects">
            <a class="project" href="https://dolocal.io" target="_blank" rel="noopener">
                <div class="project__head">
                    <div>
                        <h2 class="project__title">DoLocal</h2>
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
                        <h2 class="project__title">YaarPool</h2>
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
        </div>
    </section>
</x-page>
