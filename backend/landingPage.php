<!DOCTYPE html>
<html>
    <div class="containerNavbar">
        <div class="judul"></div>
        <div class="isi">
            <?php
            require "navbar.php";
            ?>
        </div>
    </div>
    <div class="containerHeader">
        <div class="judul"></div>
        <div class="isi">
            <div class="hero bg-base-200 min-h-screen">
                <div class="hero-content flex-col lg:flex-row-reverse">
                    <img
                    src="../img/background/bgHeader.png"
                    class="max-w-sm rounded-lg shadow-2xl"
                    />
                    <div>
                    <h1 class="text-5xl font-bold">Box Office News!</h1>
                    <p class="py-6">
                        Provident cupiditate voluptatem et in. Quaerat fugiat ut assumenda excepturi exercitationem
                        quasi. In deleniti eaque aut repudiandae et a id nisi.
                    </p>
                    <button class="btn btn-primary">Get Started</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="containerquotes">
        <div class="judul"></div>
        <div class="isi">
            <div
            class="hero min-h-screen"
            style="background-image: url(../img/background/perpus.png);"
            >
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                <h1 class="mb-5 text-5xl font-bold">Hello there</h1>
                <p class="mb-5">
                    ITB isn't just a dream. Prove it!
                </p>
                <button class="btn btn-primary">Get Started</button>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="containerBuku text-center p-16">
        <div class="judul">
            <p class="text-5xl font-semibold">New Arrival</p>
            <p>Buku-buku keren baru saja masuk katalog. Dari referensi teknis sampai bacaan inspiratif,
                semuanya siap buat kamu pinjam. Don't miss it</p>
        </div>
        <div class="isi flex justify-around py-16">
            <div class="card bg-base-100 w-96 shadow-sm">
            <figure>
                <img
                src="https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp"
                alt="Shoes" />
            </figure>
            <div class="card-body">
                <h2 class="card-title">
                Card Title
                <div class="badge badge-secondary">NEW</div>
                </h2>
                <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                <div class="card-actions justify-end">
                <div class="badge badge-outline">Fashion</div>
                <div class="badge badge-outline">Products</div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="containerUlasan p-16">
        <div class="judul text-center">
            <p class="text-5xl font-semibold">ULASAN</p>
            <p>Koleksi buku terbaru SMKN 10 sudah mendarat. Dari panduan
                coding paling update sampai buku pengembangan diri yang
                bikin kamu makin glow up secara mindset. Cek sekarang
                sebelum keduluan yang lain!</p>
        </div>
        <div class="isi py-16 flex justify-around">
            <div class="card bg-primary text-primary-content w-96">
            <div class="card-body">
                <h2 class="card-title">Card title!</h2>
                <p>A card component has a figure, a body part, and inside body there are title and actions parts</p>
                <div class="card-actions justify-end">
                <button class="btn">Buy Now</button>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="containerAjuan text-center p-16">
        <div class="judul">
            <p class="text-xl font-semibold">Request Buku Favoritmu, Kami Wujudkan!</p>
            <p>Punya referensi keren tapi belum ada di perpustakaan?
                Jangan disimpan sendiri! Ajukan judulnya di sini,
                dan bantu kami bangun koleksi paling hype di SMKN 10.</p>
        </div>
        <div class="isi flex justify-around p-16">
            <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
            <legend class="fieldset-legend">Login</legend>

            <label class="label">Email</label>
            <input type="email" class="input" placeholder="Email" />

            <label class="label">Password</label>
            <input type="password" class="input" placeholder="Password" />

            <button class="btn btn-neutral mt-4">Login</button>
            </fieldset>
        </div>
    </div>
    <div class="containerDaftar p-16">
        <div class="judul text-center">
            <p class="text-5xl font-semibold">Katalog Aspirasi Kita.</p>
            <p>Pantau status buku yang kamu ajukan atau dukung usulan
                temanmu. Suaramu yang bikin perpustakaan SMKN 10
                makin up-to-date!</p>
        </div>
        <div class="isi flex justify-around py-16">
            <div class="overflow-x-auto">
            <table class="table">
                <!-- head -->
                <thead>
                <tr>
                    <th></th>
                    <th>Name</th>
                    <th>Job</th>
                    <th>Favorite Color</th>
                </tr>
                </thead>
                <tbody>
                <!-- row 1 -->
                <tr>
                    <th>1</th>
                    <td>Cy Ganderton</td>
                    <td>Quality Control Specialist</td>
                    <td>Blue</td>
                </tr>
                <!-- row 2 -->
                <tr class="hover:bg-base-300">
                    <th>2</th>
                    <td>Hart Hagerty</td>
                    <td>Desktop Support Technician</td>
                    <td>Purple</td>
                </tr>
                <!-- row 3 -->
                <tr>
                    <th>3</th>
                    <td>Brice Swyre</td>
                    <td>Tax Accountant</td>
                    <td>Red</td>
                </tr>
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <div class="containerfaq p-16">
        <div class="judul text-center">
            <p class="text-5xl font-semibold">Ada yang Bingung? Cek di Sini Dulu!</p>
            <p>Semua jawaban soal kegalauanmu soal
                pinjam meminjam buku ada di sini.
                Masih bingung? Gas, langsung tanya
                admin lewat chat!</p>
        </div>
        <div class="isi flex flex-col justify-around py-16">
            <div class="collapse collapse-arrow bg-base-100 border border-base-300">
                <input type="radio" name="my-accordion-2" checked="checked" />
                <div class="collapse-title font-semibold">How do I create an account?</div>
                <div class="collapse-content text-sm">Click the "Sign Up" button in the top right corner and follow the registration process.</div>
            </div>
            <div class="collapse collapse-arrow bg-base-100 border border-base-300">
                <input type="radio" name="my-accordion-2" />
                <div class="collapse-title font-semibold">I forgot my password. What should I do?</div>
                <div class="collapse-content text-sm">Click on "Forgot Password" on the login page and follow the instructions sent to your email.</div>
            </div>
            <div class="collapse collapse-arrow bg-base-100 border border-base-300">
                <input type="radio" name="my-accordion-2" />
                <div class="collapse-title font-semibold">How do I update my profile information?</div>
                <div class="collapse-content text-sm">Go to "My Account" settings and select "Edit Profile" to make changes.</div>
            </div>
        </div>
    </div>
    <div class="containerFooter">
        <div class="judul"></div>
        <div class="isi">
            <?php
            require "footer.php";
            ?>
        </div>
    </div>
</html>
<!-- Created By Thoriq (24) -->