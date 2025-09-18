<?php
require_once __DIR__ . "/../src/services/post.php";

createPost(2, "Olá eu sou seu primeiro post :)");
createPost(2, "Olá, você criou mais um post, parabéns!");

getPosts(2);

seePost(1);

editPost(1, "Alterei o conteúdo do meu post!", 2);

seePost(1);

deletePost(2, 1);
