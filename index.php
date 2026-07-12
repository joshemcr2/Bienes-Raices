<?php
require 'includes/funciones.php';
incluirTemplate('header', $inicio = true); ?>

<main class="contenedor">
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
</main>
<section class="seccion contenedor">
  <h2>Casas y Pisos en Venta</h2>

  <div class="contenedor-anuncios">
    <div class="anuncio">
      <picture>
        <source srcset="build/img/anuncio1.webp" type="image/webp" />
        <source srcset="build/img/anuncio1.webp" type="image/jpeg" />
        <img src="build/img/anuncio1.jpg" alt="anuncio" loading="lazy" />
      </picture>
      <div class="contenido-anuncio">
        <h3>Casa de Lujo en el Lago</h3>
        <p>
          Casa en el lago con excelente vista, acabados de lujo a un
          excelente precio
        </p>
        <p class="precio">300.000$</p>
        <ul class="iconos-caracteristicas">
          <li>
            <img
              class="icono"
              src="build/img/icono_wc.svg"
              alt="icono wc"
              loading="lazy" />
            <p>3</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_estacionamiento.svg"
              alt="icono estacionamiento"
              loading="lazy" />
            <p>3</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_dormitorio.svg"
              alt="icono dormitorio"
              loading="lazy" />
            <p>4</p>
          </li>
        </ul>
        <a class="boton-amarillo-block" href="anuncio.php">
          Ver Propiedad
        </a>
      </div>
      <!--contenido anuncio-->
    </div>
    <!--anuncio-->
    <div class="anuncio">
      <picture>
        <source srcset="build/img/anuncio2.webp" type="image/webp" />
        <source srcset="build/img/anuncio2.webp" type="image/jpeg" />
        <img src="build/img/anuncio2.jpg" alt="anuncio" loading="lazy" />
      </picture>
      <div class="contenido-anuncio">
        <h3>Casa terminados de lujo</h3>
        <p>
          Casa con excelente vista, acabados de lujo a un excelente precio
        </p>
        <p class="precio">500.000$</p>
        <ul class="iconos-caracteristicas">
          <li>
            <img
              class="icono"
              src="build/img/icono_wc.svg"
              alt="icono wc"
              loading="lazy" />
            <p>5</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_estacionamiento.svg"
              alt="icono estacionamiento"
              loading="lazy" />
            <p>3</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_dormitorio.svg"
              alt="icono dormitorio"
              loading="lazy" />
            <p>7</p>
          </li>
        </ul>
        <a class="boton-amarillo-block" href="anuncio.php">
          Ver Propiedad
        </a>
      </div>
      <!--contenido anuncio-->
    </div>
    <!--anuncio-->
    <div class="anuncio">
      <picture>
        <source srcset="build/img/anuncio3.webp" type="image/webp" />
        <source srcset="build/img/anuncio3.webp" type="image/jpeg" />
        <img src="build/img/anuncio3.jpg" alt="anuncio" loading="lazy" />
      </picture>
      <div class="contenido-anuncio">
        <h3>Casa con piscina</h3>
        <p>
          Casa con piscina con excelente vista, acabados de lujo a un
          excelente precio
        </p>
        <p class="precio">400.000$</p>
        <ul class="iconos-caracteristicas">
          <li>
            <img
              class="icono"
              src="build/img/icono_wc.svg"
              alt="icono wc"
              loading="lazy" />
            <p>4</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_estacionamiento.svg"
              alt="icono estacionamiento"
              loading="lazy" />
            <p>4</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_dormitorio.svg"
              alt="icono dormitorio"
              loading="lazy" />
            <p>6</p>
          </li>
        </ul>
        <a class="boton-amarillo-block" href="anuncio.php">
          Ver Propiedad
        </a>
      </div>
      <!--contenido anuncio-->
    </div>
    <!--anuncio-->
  </div>
  <!--contenedor anuncio-->
  <div class="alinear-derecha">
    <a href="anuncios.php" class="boton-verde">Ver Todas</a>
  </div>
</section>
<section class="imagen-contacto">
  <h2>Encuentra la Casa de Tus Sueños</h2>
  <p>
    Llena el formulario de contacto y un asesor se pondra en contacto
    contigo a la brevedad
  </p>
  <a href="contacto.php" class="boton-amarillo">Contactanos</a>
</section>
<div class="contenedor seccion seccion-inferior">
  <section class="blog">
    <h3>Nuestro Blog</h3>
    <article class="entrada-blog">
      <div class="imagen">
        <picture>
          <source srcset="build/img/blog1.webp" type="image/webp" />
          <source srcset="build/img/blog1.jpg" type="image/jpeg" />
          <img src="build/img/blog1.jpg" alt="blog1" loading="lazy" />
        </picture>
      </div>
      <div class="texto-entrada">
        <a href="entrada.php">
          <h4>Terraza en el techo de tu casas</h4>
          <p>
            Escrito el: <span>20.10.2026 </span> por: <span>Admin</span>
          </p>
          <p>
            Consejos para construir una terraza en el techo de tu casa con
            los mejores mateiales y ahorrando dinero
          </p>
        </a>
      </div>
    </article>
    <article class="entrada-blog">
      <div class="imagen">
        <picture>
          <source srcset="build/img/blog2.webp" type="image/webp" />
          <source srcset="build/img/blog2.jpg" type="image/jpeg" />
          <img src="build/img/blog2.jpg" alt="blog2" loading="lazy" />
        </picture>
      </div>
      <div class="texto-entrada">
        <a href="entrada.php">
          <h4>Guia para Decoracion de tu hogar</h4>
          <p>
            Escrito el: <span>20.10.2026 </span> por: <span>Admin</span>
          </p>
          <p>
            Maximiza el espacio en tu hogar con esta guia, aprende a
            combinar muebles y colores para darle vida a tu espacio.
          </p>
        </a>
      </div>
    </article>
  </section>
  <section class="testimoniales">
    <h3>Testimoniales</h3>
    <div class="testimonial">
      <blockquote>
        El personal se comporto de una excelente forma, muy buena atencion y
        la casa que me ofecieron cumple con todas mis expectativas.
      </blockquote>
      <p>-Jose Muñoz</p>
    </div>
  </section>
</div>

<?php
incluirTemplate('footer') ?>