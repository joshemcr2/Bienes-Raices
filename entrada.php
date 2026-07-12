<?php
require 'includes/funciones.php';
incluirTemplate('header'); ?>

<main class="contenedor seccion contenido-centrado">
  <h1>Guia para la decoracion de tu hogar</h1>
  <picture>
    <source srcset="build/img/destacada2.webp" type="img/webp" />
    <source srcset="build/img/destacada2.jpg" type="img/jpeg" />
    <img src="build/img/destacada2.jpg" alt="destacada" loading="lazy" />
  </picture>
  <div class="resumen-propiedad">
    <p>
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam
      deleniti dicta quam culpa nesciunt magni earum, dolor alias molestias
      voluptatum impedit aut facere sunt ad et aliquam maiores vitae
      recusandae! Lorem, ipsum dolor sit amet consectetur adipisicing elit.
      Ea, ab aliquam alias eligendi culpa earum ipsum atque nostrum minus
      deserunt placeat vel distinctio maiores suscipit id nobis quia minima
      rem!Lorem Lorem ipsum dolor sit amet consectetur adipisicing elit.
      Architecto molestias quam adipisci, sit laborum itaque reprehenderit
      enim impedit ex aliquid vero laudantium, ducimus incidunt modi,
      eveniet vel error eum eligendi.
    </p>
    <p>Escrito el: <span>20.10.2026 </span> por: <span>Admin</span></p>
  </div>
</main>
<?php
incluirTemplate('footer') ?>