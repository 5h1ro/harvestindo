@include('pages/landing/layouts/main')

<head>
    @include('pages/landing/layouts/title-meta')

    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{ asset('libs/swiper/swiper-bundle.min.css') }}">

    @include('pages/landing/layouts/head-css')

</head>

@include('pages/landing/layouts/body')


{{-- @include('pages/landing/layouts/topbar') --}}

{{-- @include('pages/landing/layouts/navbar') --}}

<div class="main-content">
    <div class="page-content">

        <section
            class="pt-28 lg:pt-44 pb-28 group-data-[theme-color=violet]:bg-violet-500 group-data-[theme-color=sky]:bg-sky-500 group-data-[theme-color=red]:bg-red-500 group-data-[theme-color=green]:bg-green-500 group-data-[theme-color=pink]:bg-pink-500 group-data-[theme-color=blue]:bg-blue-500 dark:bg-neutral-900 bg-[url('../images/home/page-title.png')] bg-center bg-cover relative">
            <div class="container mx-auto">
                <div class="grid">
                    <div class="col-span-12">
                        <div class="text-center text-white">
                            <h3 class="mb-4 text-[26px]">Blog Details</h3>
                            <div class="page-next">
                                <nav class="inline-block" aria-label="breadcrumb text-center">
                                    <ol class="flex flex-wrap justify-center text-sm font-medium uppercase">
                                        <li><a href="index.html">Home</a></li>
                                        <li><i class="bx bxs-chevron-right align-middle px-2.5"></i><a
                                                href="javascript:void(0)">Blog</a></li>
                                        <li class="active" aria-current="page"><i
                                                class="bx bxs-chevron-right align-middle px-2.5"></i>Blog Details</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img src="{{ asset('images/about/shape.png') }}" alt=""
                class="absolute block bg-cover -bottom-0 dark:hidden">
            <img src="{{ asset('images/about/shape-dark.png') }}" alt=""
                class="absolute hidden bg-cover -bottom-0 dark:block">
        </section>

        <!-- Start grid -->
        <section class="py-16">
            <div class="container mx-auto">
                <div class="grid grid-cols-12 md:gap-8">
                    <div class="col-span-12 md:col-span-6 md:col-start-4">
                        <div class="text-center">
                            <p class="mb-0 font-semibold text-red-600">Fashion</p>
                            <h3 class="text-gray-900 text-[26px] dark:text-white">How to get creative in your work ?
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-12 mt-8 md:gap-14">
                    <div class="col-span-12 lg:col-span-8">
                        <div class="swiper blogdetailSlider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <img src="{{ asset('images/blog/img-11.jpg') }}" alt="" class="rounded-lg">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('images/blog/img-14.jpg') }}" alt="" class="rounded-lg">
                                </div>
                                <div class="swiper-slide">
                                    <img src="{{ asset('images/blog/img-15.jpg') }}" alt="" class="rounded-lg">
                                </div>
                            </div>
                        </div>
                        <ul class="flex flex-wrap items-center mt-3 mb-0 text-gray-500">
                            <li>
                                <div class="flex items-center">
                                    <div class="shrink-0">
                                        <img src="{{ asset('images/user/img-03.jpg') }}" alt=""
                                            class="w-12 h-12 rounded-full">
                                    </div>
                                    <div class="ltr:ml-3 rtl:mr-3">
                                        <a href="blog-author.html" class="text-gray-900 dark:text-white">
                                            <h6 class="mb-0 dark:text-gray-300">By Alice Mellor</h6>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="ltr:ml-3 rtl:mr-3">
                                <div class="flex items-center">
                                    <div class="shrink-0">
                                        <i class="uil uil-calendar-alt"></i>
                                    </div>
                                    <div class="ltr:ml-2 rtl:mr-2">
                                        <p class="mb-0 dark:text-gray-300"> Aug 02, 2021</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <div class="mt-4">
                            <h5 class="mb-2 text-gray-900 dark:text-gray-50">What makes the best co-working space?</h5>
                            <p class="text-gray-500 dark:text-gray-300">Objectively pursue diverse catalysts for change
                                for interoperable meta-services. Distinctively re-engineer revolutionary meta-services
                                and premium architectures. Intrinsically incubate intuitive opportunities and real-time
                                potentialities. Appropriately communicate one-to-one technology.</p>
                            <p class="mb-4 text-gray-500 dark:text-gray-300">Home renovations, especially those
                                involving plentiful of demolition can be a very dusty affair. The same is true as we
                                experience the emotional sensation of stress from our first instances of social
                                rejection ridicule. We quickly learn to fear and thus automatically avoid potentially
                                stressful situations of all kinds, including the most common of all making mistakes.</p>
                            <figure class="text-center blog-blockquote">
                                <blockquote class="blockquote">
                                    <p class="text-17 dark:text-gray-50">"A business consulting agency is involved in
                                        the planning, implementation, and education of businesses."</p>
                                </blockquote>
                                <figcaption class="mb-4 text-base text-gray-500 blockquote-footer dark:text-gray-300">
                                    — Creative Agency<cite title="Source Title"
                                        class="font-semibold group-data-[theme-color=violet]:text-violet-500 group-data-[theme-color=sky]:text-sky-500 group-data-[theme-color=red]:bg-red-500 group-data-[theme-color=green]:text-green-500 group-data-[theme-color=pink]:text-pink-500 group-data-[theme-color=blue]:text-blue-500">
                                        Alice Mellor</cite>
                                </figcaption>
                            </figure>
                            <p class="text-gray-500 dark:text-gray-300">Whether article spirits new her covered hastily
                                sitting her. Money witty books nor son add. Chicken age had evening believe but proceed
                                pretend mrs. At missed advice my it no sister. Miss told ham dull knew see she spot near
                                can. Spirit her entire her called.</p>
                            <p class="text-gray-500 dark:text-gray-300">The advantage of its Latin origin and the
                                relative meaninglessness of Lorum Ipsum is that the text does not attract attention to
                                itself or distract the viewer's attention from the layout.</p>
                            <div class="flex items-center my-4">
                                <div class="shrink-0">
                                    <b class="text-gray-900 dark:text-gray-50">Tags:</b>
                                </div>
                                <div class="ltr:ml-2 rtl:mr-2 flex-grow-1">
                                    <a href="javascript:void(0)"
                                        class="px-1.5 py-0.5 mt-1 text-sm font-medium text-green-500 bg-green-500/20 rounded">Business</a>
                                    <a href="javascript:void(0)"
                                        class="px-1.5 py-0.5 mt-1 text-sm font-medium text-green-500 bg-green-500/20 rounded">design</a>
                                    <a href="javascript:void(0)"
                                        class="px-1.5 py-0.5 mt-1 text-sm font-medium text-green-500 bg-green-500/20 rounded">Creative</a>
                                    <a href="javascript:void(0)"
                                        class="px-1.5 py-0.5 mt-1 text-sm font-medium text-green-500 bg-green-500/20 rounded">Event</a>
                                </div>
                            </div>
                            <ul class="flex gap-2 mb-0 md:justify-end">
                                <li>
                                    <b class="text-gray-900 dark:text-gray-50">Share post:</b>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="p-2.5 rounded bg-violet-500/20 text-violet-500">
                                        <i class="uil uil-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="p-2.5 rounded bg-green-500/20 text-green-500">
                                        <i class="uil uil-whatsapp"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="p-2.5 rounded bg-violet-500/20 text-violet-500">
                                        <i class="uil uil-linkedin-alt"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="p-2.5 rounded bg-red-500/20 text-red-500">
                                        <i class="uil uil-envelope"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="mt-8">
                            <h5
                                class="pb-3 text-gray-900 border-b border-gray-100/50 dark:text-gray-50 dark:border-zinc-700">
                                Related Blog Posts</h5>
                            <div class="pb-5 mt-8 swiper blogSlider">
                                <div class="pb-8 swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="relative overflow-hidden rounded-md group/blogpost">
                                            <img src="{{ asset('images/blog/img-04.jpg') }}" alt=""
                                                class="w-full h-[400px] object-cover duration-500 ease scale-110 rounded-md group-hover/blogpost:-translate-x-4 group-hover/blogpost:transition-all">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
                                            <div class="absolute bottom-3 ltr:left-3 rtl:right-3">
                                                <a href="blog-details.html" class="text-white">
                                                    <h5>Manage white space in responsive layouts ?</h5>
                                                </a>
                                                <p class="mt-1 text-gray-200"> <a href="blog-author.html"
                                                        class="font-bold text-white-50">Rebecca Swartz</a> - 5 mins ago
                                                </p>
                                            </div>
                                        </div>
                                    </div><!--end blogSlider-->
                                    <div class="swiper-slide">
                                        <div class="relative overflow-hidden rounded-md group/blogpost">
                                            <img src="{{ asset('images/blog/img-05.jpg') }}" alt=""
                                                class="w-full h-[400px] object-cover duration-500 ease scale-110 rounded-md group-hover/blogpost:-translate-x-4 group-hover/blogpost:transition-all">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
                                            <div class="absolute bottom-3 ltr:left-3 rtl:right-3">
                                                <a href="blog-details.html" class="text-white">
                                                    <h5>A day in the of a professional fashion designer</h5>
                                                </a>
                                                <p class="mt-1 text-gray-200"> <a href="blog-author.html"
                                                        class="font-bold text-white-50">Rebecca Swartz</a> - 5 mins ago
                                                </p>
                                            </div>
                                        </div>
                                    </div><!--end blogSlider-->
                                    <div class="swiper-slide">
                                        <div class="relative overflow-hidden rounded-md group/blogpost">
                                            <img src="{{ asset('images/blog/img-06.jpg') }}" alt=""
                                                class="w-full h-[400px] object-cover duration-500 ease scale-110 rounded-md group-hover/blogpost:-translate-x-4 group-hover/blogpost:transition-all">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50"></div>
                                            <div class="absolute bottom-3 ltr:left-3 rtl:right-3">
                                                <a href="blog-details.html" class="text-white">
                                                    <h5>Design your apps in your own way</h5>
                                                </a>
                                                <p class="mt-1 text-gray-200"> <a href="blog-author.html"
                                                        class="font-bold text-white-50">Rebecca Swartz</a> - 5 mins ago
                                                </p>
                                            </div>
                                        </div>
                                    </div><!--swiper-slide-->
                                </div>
                                <div class="swiper-pagination"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 lg:col-span-4">
                        <form class="relative">
                            <input
                                class="w-full rounded placeholder:text-sm border-gray-100/50 dark:bg-transparent dark:border-gray-800"
                                type="text" placeholder="Search...">
                            <button class="absolute rounded top-3 ltr:right-4 rtl:left-4" type="submit"><span
                                    class="text-gray-500 mdi mdi-magnify"></span></button>
                        </form>
                        <div class="mt-8">
                            <h6 class="mb-2 text-gray-900 text-16 dark:text-gray-50">Categories</h6>
                            <div class="w-full h-0.5 rounded-full bg-gray-100/60 dark:bg-gray-500/20">
                                <div class="group-data-[theme-color=violet]:bg-violet-500 group-data-[theme-color=sky]:bg-sky-500 group-data-[theme-color=red]:bg-red-500 group-data-[theme-color=green]:bg-green-500 group-data-[theme-color=pink]:bg-pink-500 group-data-[theme-color=blue]:bg-blue-500 w-[25%] h-0.5 ltr:rounded-l-full rtl:rounded-r-full"
                                    role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                            <div class="my-4">
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="education">Education</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        checked type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Business">Business</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        checked type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Information">Information</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Interview">Interview</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Interview">Travel</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Interview">Jobs</label>
                                </div>
                                <div class="mb-3">
                                    <input
                                        class="rounded cursor-pointer border-gray-100/50 bg-gray-50 group-data-[theme-color=violet]:checked:bg-violet-500 group-data-[theme-color=sky]:checked:bg-sky-500 group-data-[theme-color=red]:checked:bg-red-500 group-data-[theme-color=green]:checked:bg-green-500 group-data-[theme-color=pink]:checked:bg-pink-500 group-data-[theme-color=blue]:checked:bg-blue-500 checked:border-transparent focus:ring-0 focus:ring-offset-0 dark:bg-zinc-700 dark:border-zinc-600 checked:dark:bg-violet-500/20"
                                        type="checkbox" value="" id="education">
                                    <label class="align-middle ltr:ml-2 rtl:mr-2 dark:text-gray-300"
                                        for="Interview">Fashion</label>
                                </div>
                            </div>
                        </div>
                        <div class="mt-8">
                            <h6 class="mb-2 text-gray-900 text-16 dark:text-gray-50">Popular Post</h6>
                            <div class="w-full h-0.5 rounded-full bg-gray-100/60 dark:bg-gray-500/20">
                                <div class="group-data-[theme-color=violet]:bg-violet-500 group-data-[theme-color=sky]:bg-sky-500 group-data-[theme-color=red]:bg-red-500 group-data-[theme-color=green]:bg-green-500 group-data-[theme-color=pink]:bg-pink-500 group-data-[theme-color=blue]:bg-blue-500 w-[25%] h-0.5 ltr:rounded-l-full rtl:rounded-r-full"
                                    role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                            <ul class="my-4">
                                <li
                                    class="flex flex-wrap items-center pb-4 mb-4 border-b gap-y-3 md:gap-y-0 border-gray-100/50 dark:border-zinc-600">
                                    <img src="{{ asset('images/blog/img-01.jpg') }}" alt=""
                                        class="w-[86px] object-cover h-16 rounded">
                                    <div class="ltr:ml-3 rtl:mr-3 grow">
                                        <a href="blog-details.html"
                                            class="overflow-hidden font-medium text-gray-900 truncate dark:text-gray-50">The
                                            evolution of landing page creativity</a>
                                        <span class="block text-sm text-gray-500 dark:text-gray-300">Aug 10,
                                            2021</span>
                                    </div>
                                </li>
                                <li
                                    class="flex flex-wrap items-center pb-4 mb-4 border-b gap-y-3 md:gap-y-0 border-gray-100/50 dark:border-zinc-600">
                                    <img src="{{ asset('images/blog/img-02.jpg') }}" alt=""
                                        class="w-[86px] object-cover h-16 rounded">
                                    <div class="ltr:ml-3 rtl:mr-3 grow"><a href="blog-details.html"
                                            class="overflow-hidden font-medium text-gray-900 truncate dark:text-gray-50">Beautiful
                                            day with friends in paris</a>
                                        <span class="block text-sm text-gray-500 dark:text-gray-300">Jun 24,
                                            2021</span>
                                    </div>
                                </li>
                                <li
                                    class="flex flex-wrap items-center pb-4 mb-4 border-b gap-y-3 md:gap-y-0 border-gray-100/50 dark:border-zinc-600">
                                    <img src="{{ asset('images/blog/img-03.jpg') }}" alt=""
                                        class="w-[86px] object-cover h-16 rounded">
                                    <div class="ltr:ml-3 rtl:mr-3 grow"><a href="blog-details.html"
                                            class="overflow-hidden font-medium text-gray-900 truncate dark:text-gray-50">Project
                                            discussion with team</a>
                                        <span class="block text-sm text-gray-500 dark:text-gray-300">July 13,
                                            2021</span>
                                    </div>
                                </li>
                                <li class="flex flex-wrap items-center pb-4 mb-4 gap-y-3 md:gap-y-0">
                                    <img src="{{ asset('images/blog/img-10.jpg') }}" alt=""
                                        class="w-[86px] object-cover h-16 rounded">
                                    <div class="ltr:ml-3 rtl:mr-3 grow"><a href="blog-details.html"
                                            class="overflow-hidden font-medium text-gray-900 truncate dark:text-gray-50">Smartest
                                            Applications for Business</a>
                                        <span class="block text-sm text-gray-500 dark:text-gray-300">Feb 01,
                                            2021</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="mt-8">
                            <h6 class="mb-2 text-gray-900 text-16 dark:text-gray-50">Follow & Connect</h6>
                            <div class="w-full h-0.5 rounded-full bg-gray-100/60 dark:bg-gray-500/20">
                                <div class="group-data-[theme-color=violet]:bg-violet-500 group-data-[theme-color=sky]:bg-sky-500 group-data-[theme-color=red]:bg-red-500 group-data-[theme-color=green]:bg-green-500 group-data-[theme-color=pink]:bg-pink-500 group-data-[theme-color=blue]:bg-blue-500 w-[25%] h-0.5 ltr:rounded-l-full rtl:rounded-r-full"
                                    role="progressbar" style="width: 25%" aria-valuenow="25" aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                            <ul class="flex flex-wrap gap-3 mt-4">
                                <li
                                    class="leading-9 text-center ease-in rounded-full w-9 h-9 bg-gray-50 group-data-[theme-color=violet]:hover:bg-violet-500 group-data-[theme-color=sky]:hover:bg-sky-500 group-data-[theme-color=red]:hover:bg-red-500 group-data-[theme-color=green]:hover:bg-green-500 group-data-[theme-color=pink]:hover:bg-pink-500 group-data-[theme-color=blue]:hover:bg-blue-500 hover:text-white hover:transition-all dark:bg-gray-500/20 dark:text-white dark:hover:bg-violet-500/20 dark:hover:text-gray-50">
                                    <a href="javascript:void(0)"><i class="uil uil-facebook-f"></i></a>
                                </li>
                                <li
                                    class="leading-9 text-center ease-in rounded-full w-9 h-9 bg-gray-50 group-data-[theme-color=violet]:hover:bg-violet-500 group-data-[theme-color=sky]:hover:bg-sky-500 group-data-[theme-color=red]:hover:bg-red-500 group-data-[theme-color=green]:hover:bg-green-500 group-data-[theme-color=pink]:hover:bg-pink-500 group-data-[theme-color=blue]:hover:bg-blue-500 hover:text-white hover:transition-all dark:bg-gray-500/20 dark:text-white dark:hover:bg-violet-500/20 dark:hover:text-gray-50">
                                    <a href="javascript:void(0)"><i class="uil uil-whatsapp"></i></a>
                                </li>
                                <li
                                    class="leading-9 text-center ease-in rounded-full w-9 h-9 bg-gray-50 group-data-[theme-color=violet]:hover:bg-violet-500 group-data-[theme-color=sky]:hover:bg-sky-500 group-data-[theme-color=red]:hover:bg-red-500 group-data-[theme-color=green]:hover:bg-green-500 group-data-[theme-color=pink]:hover:bg-pink-500 group-data-[theme-color=blue]:hover:bg-blue-500 hover:text-white hover:transition-all dark:bg-gray-500/20 dark:text-white dark:hover:bg-violet-500/20 dark:hover:text-gray-50">
                                    <a href="javascript:void(0)"><i class="uil uil-twitter-alt"></i></a>
                                </li>
                                <li
                                    class="leading-9 text-center ease-in rounded-full w-9 h-9 bg-gray-50 group-data-[theme-color=violet]:hover:bg-violet-500 group-data-[theme-color=sky]:hover:bg-sky-500 group-data-[theme-color=red]:hover:bg-red-500 group-data-[theme-color=green]:hover:bg-green-500 group-data-[theme-color=pink]:hover:bg-pink-500 group-data-[theme-color=blue]:hover:bg-blue-500 hover:text-white hover:transition-all dark:bg-gray-500/20 dark:text-white dark:hover:bg-violet-500/20 dark:hover:text-gray-50">
                                    <a href="javascript:void(0)"><i class="uil uil-dribbble"></i></a>
                                </li>
                                <li
                                    class="leading-9 text-center ease-in rounded-full w-9 h-9 bg-gray-50 group-data-[theme-color=violet]:hover:bg-violet-500 group-data-[theme-color=sky]:hover:bg-sky-500 group-data-[theme-color=red]:hover:bg-red-500 group-data-[theme-color=green]:hover:bg-green-500 group-data-[theme-color=pink]:hover:bg-pink-500 group-data-[theme-color=blue]:hover:bg-blue-500 hover:text-white hover:transition-all dark:bg-gray-500/20 dark:text-white dark:hover:bg-violet-500/20 dark:hover:text-gray-50">
                                    <a href="javascript:void(0)"><i class="uil uil-envelope"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End grid -->

    </div>
</div>


{{-- @include('pages/landing/layouts/footer') --}}

@include('pages/landing/layouts/vendor-scripts')

<script src="{{ asset('js/pages/dropdown&modal.init.js') }}"></script>

<!-- Swiper Js -->
<script src="{{ asset('libs/swiper/swiper-bundle.min.js') }}"></script>

<!-- Blog Init Js -->
<script src="{{ asset('js/pages/blog-details.init.js') }}"></script>

<script src="{{ asset('js/pages/nav&tabs.js') }}"></script>

<script src="{{ asset('js/app.js') }}"></script>

</body>

</html>
