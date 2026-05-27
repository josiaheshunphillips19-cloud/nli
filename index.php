<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Neo Learning Initiative | Empowering Youth</title>
  <meta name="description" content="Neo Learning Initiative empowers young learners in Ghana with reading, digital literacy, career guidance, and mentoring support.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="NEO-LEARNING-INITIATIVE.png" type="image/png" sizes="64x64">
  <link rel="shortcut icon" href="NEO-LEARNING-INITIATIVE.png" type="image/png">
  <link rel="apple-touch-icon" href="NEO-LEARNING-INITIATIVE.png">
  <link rel="manifest" href="site.webmanifest">
  <meta name="theme-color" content="#0f172a">
</head>
<body class="bg-white text-slate-900">
  <?php include __DIR__ . '/header.php'; ?>

  <main id="home" class="space-y-24">
    <section class="relative overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 py-20 lg:py-24">
        <div class="grid gap-14 lg:grid-cols-[1.1fr_0.9fr] items-center">
          <div class="space-y-8">
            <p class="inline-flex items-center rounded-full bg-violet-100 px-4 py-2 text-sm font-semibold text-violet-700">Transforming education for every young learner</p>
            <h1 class="text-4xl font-semibold tracking-tight text-slate-950 sm:text-5xl xl:text-6xl">Empowering youth with knowledge, skills, and confidence to thrive in the digital age.</h1>
            <p class="max-w-2xl text-lg leading-8 text-slate-600">Neo Learning Initiative builds a brighter future through reading enhancement, digital literacy, career coaching, and mentoring programs designed for young Ghanaian learners.</p>
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
              <a href="#donate" class="inline-flex items-center justify-center rounded-full bg-slate-900 px-8 py-4 text-base font-semibold text-white transition hover:bg-slate-800">Donate Now</a>
              <a href="#services" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-8 py-4 text-base font-semibold text-slate-900 transition hover:border-slate-400">Explore Services</a>
            </div>
          </div>

          <div class="relative">
            <div class="hero-card rounded-[2rem] border border-slate-200 shadow-2xl shadow-slate-900/10 overflow-hidden bg-gradient-to-br from-slate-950 via-violet-800 to-blue-700 p-8 text-white">
              <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.35),_transparent_40%)]"></div>
              <div class="relative flex h-full flex-col justify-between gap-6">
                <div class="space-y-4">
                  <p class="text-sm uppercase tracking-[0.24em] text-slate-200/80">Youth Learning</p>
                  <h2 class="text-3xl font-semibold">A brighter learning journey starts here.</h2>
                  <p class="max-w-md text-slate-200/90">Join our mission to deliver structured support, digital tools, and mentorship that help young students reach their full potential.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                  <div class="rounded-3xl bg-white/10 p-5">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-200/80">Focus</p>
                    <p class="mt-3 text-base font-semibold">Reading & Digital Skills</p>
                  </div>
                  <div class="rounded-3xl bg-white/10 p-5">
                    <p class="text-sm uppercase tracking-[0.24em] text-slate-200/80">Support</p>
                    <p class="mt-3 text-base font-semibold">Mentoring & Coaching</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="about" class="bg-slate-950 text-white">
      <div class="max-w-7xl mx-auto px-6 py-16 rounded-[2rem] border border-white/10 shadow-2xl shadow-slate-900/10">
        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] items-center">
          <div>
            <p class="text-sm uppercase tracking-[0.24em] text-violet-300">About Us</p>
            <h2 class="mt-4 text-3xl font-semibold">Purpose-driven education for young leaders.</h2>
            <p class="mt-6 text-lg leading-8 text-slate-300">Neo Learning Initiative is dedicated to equipping youth with the reading, digital, and career skills they need to succeed. Our programs blend practical training, mentorship, and community support for measurable impact.</p>
          </div>
          <div class="rounded-3xl bg-slate-900/80 p-8 shadow-xl shadow-violet-500/10">
            <p class="text-base leading-8 text-slate-300">We create learning pathways that are inclusive, inspiring, and tailored to the needs of young learners. Every step we take is grounded in trust, clarity, and the belief that education is the foundation of tomorrow’s success.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="services" class="max-w-7xl mx-auto px-6 py-16">
      <div class="space-y-6 text-center">
        <p class="text-sm uppercase tracking-[0.24em] text-violet-600">Our Services</p>
        <h2 class="text-3xl font-semibold text-slate-950 sm:text-4xl">Five core areas that support young learners.</h2>
        <p class="mx-auto max-w-2xl text-base leading-8 text-slate-600">Our programs cover essential learning, skill development, and guidance for students who want to build confidence, creativity, and career readiness.</p>
      </div>

      <div class="mt-12 grid gap-6 lg:grid-cols-3">
        <article class="service-card rounded-[2rem] border border-slate-200/80 bg-white p-8 shadow-lg shadow-slate-900/5">
          <p class="text-sm uppercase tracking-[0.24em] text-violet-600">01</p>
          <h3 class="mt-4 text-xl font-semibold text-slate-950">Reading Skills Enhancement</h3>
          <p class="mt-3 text-slate-600">Strengthening literacy through guided reading practices, comprehension exercises, and confidence-building lessons.</p>
        </article>
        <article class="service-card rounded-[2rem] border border-slate-200/80 bg-white p-8 shadow-lg shadow-slate-900/5">
          <p class="text-sm uppercase tracking-[0.24em] text-violet-600">02</p>
          <h3 class="mt-4 text-xl font-semibold text-slate-950">Skills Development</h3>
          <p class="mt-3 text-slate-600">Practical workshops that help learners build communication, problem-solving, and collaboration skills.</p>
        </article>
        <article class="service-card rounded-[2rem] border border-slate-200/80 bg-white p-8 shadow-lg shadow-slate-900/5">
          <p class="text-sm uppercase tracking-[0.24em] text-violet-600">03</p>
          <h3 class="mt-4 text-xl font-semibold text-slate-950">Digital Literacy</h3>
          <p class="mt-3 text-slate-600">Introducing learners to essential digital tools, online safety, and technology skills for a modern world.</p>
        </article>
        <article class="service-card rounded-[2rem] border border-slate-200/80 bg-white p-8 shadow-lg shadow-slate-900/5">
          <p class="text-sm uppercase tracking-[0.24em] text-violet-600">04</p>
          <h3 class="mt-4 text-xl font-semibold text-slate-950">Career Guidance</h3>
          <p class="mt-3 text-slate-600">Helping students explore career paths, set goals, and plan the steps needed to achieve them.</p>
        </article>
        <article class="service-card rounded-[2rem] border border-slate-200/80 bg-white p-8 shadow-lg shadow-slate-900/5">
          <p class="text-sm uppercase tracking-[0.24em] text-violet-600">05</p>
          <h3 class="mt-4 text-xl font-semibold text-slate-950">Mentoring & Coaching</h3>
          <p class="mt-3 text-slate-600">One-on-one guidance and group coaching that nurtures confidence, leadership, and a growth mindset.</p>
        </article>
      </div>
    </section>

    <section id="donate" class="bg-slate-950 text-white">
      <div class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] items-center">
          <div class="space-y-6">
            <p class="text-sm uppercase tracking-[0.24em] text-violet-300">Donate</p>
            <h2 class="text-3xl font-semibold sm:text-4xl">Support our mission with a secure donation.</h2>
            <p class="max-w-xl text-slate-300">Your contribution ensures that more young learners in Ghana have access to education, mentoring, and technology resources.</p>
          </div>
          <div class="rounded-[2rem] border border-white/10 bg-white/5 p-10 shadow-2xl shadow-violet-900/20">
            <div class="space-y-8">
              <div class="rounded-3xl bg-slate-900/90 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-violet-300">Mobile Money</p>
                <p class="mt-3 text-xl font-semibold text-white">MTN MoMo - 0553147837</p>
                <p class="mt-1 text-slate-300">MoMo Pay ID: 479106</p>
              </div>
              <div class="rounded-3xl bg-slate-900/90 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-violet-300">Bank Transfer</p>
                <p class="mt-3 text-xl font-semibold text-white">Guaranty Trust Bank (GT BANK)</p>
                <div class="mt-4 space-y-3 text-slate-300">
                  <p><span class="font-semibold text-slate-100">Cedi Account:</span> 345200100502</p>
                  <p><span class="font-semibold text-slate-100">Dollar Account:</span> 3452002001601</p>
                </div>
              </div>
              <p class="text-sm text-slate-400">Thank you for trusting Neo Learning Initiative with your support. Every contribution helps us reach more students with quality learning experiences.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>
