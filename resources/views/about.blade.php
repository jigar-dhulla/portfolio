<x-page title="About - Jigar Dhulla"
        description="About Jigar Dhulla, a backend engineer in Pune who designs applications and APIs, leads teams and organises the Laravel Pune meetups.">
    <section class="section section--split">
        <div>
            <h1 class="section__title">About me</h1>
        </div>

        <div class="about__body">
            <p>I was born and raised in Mumbai and now live in Pune.</p>

            <p>
                Most of my work is on the backend: designing applications and APIs, working with MySQL,
                integrating 3rd party APIs. As a lead I plan the work, run the team&rsquo;s sprints in JIRA,
                write robust code, set architectural standards, and lead peer code reviews.
            </p>

            <p>
                Outside work, I organise and host the Laravel Pune community meets.
                Enjoy playing table-tennis.
            </p>

            <div class="tag-row">
                @foreach (['PHP', 'Laravel', 'MySQL', 'Docker', 'AWS', 'Terraform', 'Python', 'React'] as $skill)
                    <span class="tag tag-outline">{{ $skill }}</span>
                @endforeach
            </div>
        </div>
    </section>
</x-page>
