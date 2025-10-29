<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNKNOWN</title>
    <link rel="stylesheet" href="/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
    body {
    background-color: rgb(255, 255, 255);
}

.content-center {
    background-color: rgb(255, 255, 255);
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-left: 240px;
    padding: 50px;
    transition: margin-left 0.5s ease;
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 240px;
    background-color: rgb(255, 255, 255);
    text-align: center;
    padding: 1rem 0;
    z-index: 1050;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.sidebar p {
    font-weight: 600;
    text-align: center;
}

.sidebar a {
    color: rgb(0, 0, 0);
    text-decoration: none;
    display: flex;
    padding: 10px 25px;
    border-radius: 8px;
    margin-bottom: 5px;
    transition: background-color 0.2s ease;
    font-size: 1.1rem;
    font-weight: 400;
    margin-right: auto;
    justify-content: center;
    gap: 20px;
}

.sidebar a:hover {
    background-color: rgb(255, 255, 255);
}

.logout-btn {
    width: 100%;
    margin-top: auto;
    padding: 10px 20px;
    margin-bottom: 10px;
    background-color: rgb(255, 0, 0);
    color: rgb(255, 255, 255);
    text-align: center;
    border-radius: 8px;
    text-decoration: none;
}

.logout-btn:hover {
    background-color: rgb(255, 0, 0);
    color: rgb(255, 255, 255)
}

.menu-btn {
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background-color: #ffffff;
    border: none;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
    display: none;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.menu-btn i {
    font-size: 18px;
    color: rgb(62, 61, 61);
}

.menu-btn:hover {
    background-color: rgb(255, 255, 255);
    transform: scale(1.05);
}

.post {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    width: 100%;
    max-width: 600px;
    margin-bottom: 10px;
}

.user-small-img img {
    width: 50px;
    height: 50px;
    object-fit: cover;
}

.post .card-img {
    width: auto;
}

.card img {
    width: 100%;
    max-width: 500px;
    object-fit: cover;
    border-radius: 10px;
    display: block;
    margin: 0 auto;
}

.post textarea {
    width: 100%;
    min-height: 50px;
    max-height: 500px;
    overflow: hidden;
    resize: none;
    border: none;
    outline: none;
    font-size: 1.3rem;
    background-color: transparent;
    box-sizing: border-box;
    padding: 10px 0;
}

.post textarea::placeholder {
    color: #6c757d;
    font-size: 1.3rem;
}

.post .share-box {
    margin-left: auto;
}

.post .icon-btn {
    font-size: 1.4rem;
    color: #1893e6ff;
    transition: color 0.2s ease;
}

.post .icon-btn:hover {
    color: #0d8ae5;
}

.post .btn-post {
    background-color: #1d9bf0;
    color: white;
    border: none;
    border-radius: 25px;
    padding: 6px 18px;
    font-weight: 500;
    transition: background-color 0.5s ease;
    display: flex;
    justify-content: center;
}

.post .btn-post:hover {
    background-color: #0d8ae5;
}

.preview img {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 10px;
    margin-top: 10px;
}

@media (max-width: 768px) {

    .content-center{
        margin-left: auto;
        padding: 20px;
    }
    .post {
        max-width: 95%;
        font-size: 0.8rem;
    }
    .post textarea {
        min-height: 10px;
        max-height: 160px;
        font-size: 0.8rem;
    }
    .sidebar {
        width: 150px;
        left: -150px;
        border-right: 1px solid #dee2e6;
    }
    .sidebar p {
        padding: 10px 0 0 10px;
        font-size: medium;
        font-weight: 500;
        text-align: center;
    }
    .sidebar a {
        padding: 10px 25px;
        margin-bottom: 5px;
        font-size: 0.8rem;
        gap: 10px;
    }
    .sidebar svg {
        width: 18px;
        height: 18px;
    }
    .logout-btn {
        font-size: 1rem;
    }
    .sidebar.active {
        left: 0;
    }
    .menu-btn {
        display: flex;
        font-size: 1px;
    }
    .user-small-img img {
        width: 40px;
        height: 40px;
        object-fit: cover;
    }
    .post textarea::placeholder {
        font-size: 0.8rem;
    }
    .post .icon-btn{
         font-size: 1rem;
    }
    .post .btn-post  {
        font-size: 0.6rem;
    }
    .card img,
    .preview img {
        max-height: 200px;
    }
}
</style>

<body>
    <div class="container content-center">
        <div class="sidebar" id="sidebar">
            <p class="h4 mb-4">Menü</p>
            <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-house-fill" viewBox="0 0 16 16">
                    <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z"/>
                    <path d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293z"/>
                </svg> Ana Sayfa
            </a>
            <a href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                    <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                </svg> Profil
            </a>
            <a href="#" class="logout-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z"/>
                    <path fill-rule="evenodd" d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                </svg> Çıkış Yap</a>
        </div>
        <button class="menu-btn" id="toggleBtn">
            <i class="bi bi-list"></i>
        </button>


        <div class="post border border-1 border-gray rounded-3 p-3">
            <div class="d-flex gap-3">
                <div class="user-small-img ">
                    <img class="rounded-5" src="https://picsum.photos/50 " alt=" ">
                </div>
                <div class="flex-grow-1 d-flex flex-column">
                    <textarea placeholder="What's happening?" id="postText" maxlength="350"></textarea>
                    <div class="preview" id="imagePreview"></div>
                    <hr>
                    <div class="d-flex mt-2">
                        <div class="icon-box">
                            <label for="imageInput" class="icon-btn">
                             <i class="bi bi-image"></i>
                             </label>
                            <input type="file" id="imageInput" accept="image/*" hidden>
                        </div>
                        <div class="share-box">
                            <button class="btn-post" id="postButton">Paylaş</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="post border border-1 border-gray rounded-3 ">
            <div class="user-info p-3 rounded-2 d-flex justify-content-start align-items-center ">
                <div class="user-small-img "> <img class="rounded-5 me-3 " src="https://picsum.photos/50 " alt=" "> </div>
                <div class="user-name d-flex flex-column gap-0 "> <a class="link-dark link-underline link-underline-opacity-0 " href=" ">Kadir Eren Akbulut</a> <a class="link-secondary link-underline link-underline-opacity-0 " href=" ">@kadirerenakblt</a> </div>
            </div>
            <div class="card p-3 border-0 ">
                <div class="card-text mb-3 ">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Optio nam, officia dolor cum porro deleniti inventore, labore veritatis id adipisci voluptatum voluptas eveniet delectus magni laborum repellat nemo, sapiente commodi ratione eum?
                    Debitis nostrum explicabo distinctio. Autem facilis vero tempore. Reiciendis facere minus eligendi veritatis aspernatur! Quibusdam deleniti itaque pariatur. </div>
                <div class="card-img">
                    <div class="card-img"> <img class="img-fluid rounded-3 " src="https://picsum.photos/400/300 " alt=" "> </div>
                </div>
            </div>
        </div>
        <div class="post border border-1 border-gray rounded-3 ">
            <div class="user-info p-3 rounded-2 d-flex justify-content-start align-items-center ">
                <div class="user-small-img "> <img class="rounded-5 me-3 " src="https://picsum.photos/50 " alt=" "> </div>
                <div class="user-name d-flex flex-column gap-0 "> <a class="link-dark link-underline link-underline-opacity-0 " href=" ">Kadir Eren Akbulut</a> <a class="link-secondary link-underline link-underline-opacity-0 " href=" ">@kadirerenakblt</a> </div>
            </div>
            <div class="card p-3 border-0 ">
                <div class="card-text mb-3 ">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Optio nam, officia dolor cum porro deleniti inventore, labore veritatis id adipisci voluptatum voluptas eveniet delectus magni laborum repellat nemo, sapiente commodi ratione eum?
                    Debitis nostrum explicabo distinctio. Autem facilis vero tempore. Reiciendis facere minus eligendi veritatis aspernatur! Quibusdam deleniti itaque pariatur. </div>
                <div class="card-img"> <img class="img-fluid rounded-3 " src="https://picsum.photos/400/300 " alt=" "> </div>
            </div>
        </div>
        <div class="post border border-1 border-gray rounded-3 ">
            <div class="user-info p-3 rounded-2 d-flex justify-content-start align-items-center ">
                <div class="user-small-img "> <img class="rounded-5 me-3 " src="https://picsum.photos/50 " alt=" "> </div>
                <div class="user-name d-flex flex-column gap-0 "> <a class="link-dark link-underline link-underline-opacity-0 " href=" ">Kadir Eren Akbulut</a> <a class="link-secondary link-underline link-underline-opacity-0 " href=" ">@kadirerenakblt</a> </div>
            </div>
            <div class="card p-3 border-0 ">
                <div class="card-text mb-3 ">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Optio nam, officia dolor cum porro deleniti inventore, labore veritatis id adipisci voluptatum voluptas eveniet delectus magni laborum repellat nemo, sapiente commodi ratione eum?
                    Debitis nostrum explicabo distinctio. Autem facilis vero tempore. Reiciendis facere minus eligendi veritatis aspernatur! Quibusdam deleniti itaque pariatur. </div>
                <div class="card-img"> <img class="img-fluid rounded-3 " src="https://picsum.photos/400/300 " alt=" "> </div>
            </div>
        </div>

    </div>
    <script>
        const sidebar = document.getElementById("sidebar");
        const toggleBtn = document.getElementById("toggleBtn");
        const icon = toggleBtn.querySelector("i");

        toggleBtn.addEventListener("click", function() {
            sidebar.classList.toggle("active");
            if (sidebar.classList.contains("active")) {
                icon.classList.replace("bi-list", "bi-x-lg");
            } else {
                icon.classList.replace("bi-x-lg", "bi-list");
            }
        });

        // Textarea otomatik yükseklik
        document.querySelectorAll("textarea").forEach((t) => {
            function resize() {
                t.style.height = "auto";
                t.style.height = t.scrollHeight + "px";
            }
            t.addEventListener("input", resize);
            window.addEventListener("resize", resize);
        });

        // Görsel önizleme
        const imageInput = document.getElementById("imageInput");
        const imagePreview = document.getElementById("imagePreview");
        imageInput.addEventListener("change", function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="preview">`;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>

</html>