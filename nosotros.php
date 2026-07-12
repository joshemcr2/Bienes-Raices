<?php
require 'includes/funciones.php';
incluirTemplate('header'); ?>

<main class="contenedor">
  <h1>Conoce Sobre Nosotros</h1>
  <div class="contenido-nosotros">
    <div class="imagen">
      <picture>
        <source srcset="build/img/nosotros.webp" type="image/webp" />
        <source srcset="build/img/nosotros.jpg" type="image/jpeg" />
        <img src="build/img/nosotros.jpg" alt="nosotros" loading="lazy" />
      </picture>
    </div>
    <div class="texto-nosotros">
      <blockquote>25 Años de Experiencia</blockquote>
      <p>
        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Facilis,
        labore. Quasi quae animi culpa soluta mollitia dolorum cum ab
        inventore incidunt, assumenda quia placeat doloremque, in, ea minus
        voluptates expedita. Lorem ipsum dolor sit amet, consectetur
        adipisicing elit. Repellendus asperiores quas optio culpa provident,
        eum eligendi molestias non a cumque pariatur rem qui ex porro, odit
        deserunt dolor voluptatum expedita.
      </p>
      <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse quos
        voluptatem alias ducimus similique, animi possimus laudantium a,
        autem adipisci tempora reiciendis beatae, modi consectetur quisquam
        incidunt quibusdam provident officiis?
      </p>
    </div>
  </div>
</main>
<section class="contenedor">
  <h1>Mas Sobre Nosotros</h1>
  <div class="iconos-nosotros">
    <div class="icono">
      <img
        src="build/img/icono1.svg"
        alt="icono seguridad"
        loading="lazy" />
      <h3>Seguridad</h3>
      <p>
        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quibusdam
        architecto vitae illo fugit, adipisci sint eligendi nesciunt, aut
        mollitia, praesentium similique odit necessitatibus molestias nemo
        ipsum quam error laboriosam. Quae?
      </p>
    </div>
    <div class="icono">
      <img src="build/img/icono2.svg" alt="icono precio" loading="lazy" />
      <h3>Precio</h3>
      <p>
        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quibusdam
        architecto vitae illo fugit, adipisci sint eligendi nesciunt, aut
        mollitia, praesentium similique odit necessitatibus molestias nemo
        ipsum quam error laboriosam. Quae?
      </p>
    </div>
    <div class="icono">
      <img src="build/img/icono3.svg" alt="icono tiempo" loading="lazy" />
      <h3>Tiempo</h3>
      <p>
        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quibusdam
        architecto vitae illo fugit, adipisci sint eligendi nesciunt, aut
        mollitia, praesentium similique odit necessitatibus molestias nemo
        ipsum quam error laboriosam. Quae?
      </p>
    </div>
  </div>
</section>
<?php
incluirTemplate('footer') ?>