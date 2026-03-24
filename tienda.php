<?php

require_once __DIR__ . '/layout/header.php';
echo userSession(false);

?>

<link rel="stylesheet" href="<?= $config['cdn']; ?>/css/tienda.css">

<main class="tienda-page">
	<div class="tienda-layout">
		<section class="tienda-main">
			<article class="tienda-alert-banner">
				<img class="img-fluid" width="23" height="21" src="<?= $config['cdn']; ?>/img/alerta.png" alt="Alerta">
				<span><strong>HSP</strong> no es responsable de ningun tipo de devolucion. Ten cuidado al momento de hacer tus compras.</span>
			</article>

			<article class="tienda-info-card">
				<h2>Compra <span class="tienda-accent">PAQUETES VIP</span></h2>
				<p>Obtener VIP Points es la unica manera de comprar tu suscripcion VIP y acceder a la tienda exclusiva.</p>
				<h2>Compra <span class="tienda-accent">VIP Points</span></h2>
				<p>Obtener VIP Points es la unica manera de comprar tu suscripcion VIP y acceder a la tienda exclusiva.</p>
			</article>

			<article class="tienda-package-card">
				<div class="tienda-package-title">
					<span class="tienda-accent">Paquete VIP - PLATA HSP</span>
					<img class="img-fluid" width="33" height="34" src="<?= $config['cdn']; ?>/img/flechas.png" alt="Flechas">
					<img class="img-fluid" width="40" height="33" src="<?= $config['cdn']; ?>/img/plata.png" alt="Plata">
				</div>
				<p><span class="tienda-accent">El VIP Plata</span> incluye 5 diamantes y 5 creditos por cada 30 minutos conectados, enable 100 especial, placa distintiva, variedad de comandos especiales y PASE DE BATALLA VIP.</p>
				<p><span class="tienda-accent">Vas a recibir:</span> 50 Creditos + 100 VIP Points<br><span class="tienda-accent">Rango:</span> VIP Plata</p>
				<button class="tienda-buy-button" type="button">Cómpralo ahora por $8</button>
			</article>

			<article class="tienda-package-card">
				<div class="tienda-package-title">
					<span class="tienda-accent">Paquete VIP - ORO HSP</span>
					<img class="img-fluid" width="33" height="34" src="<?= $config['cdn']; ?>/img/flechas.png" alt="Flechas">
					<img class="img-fluid" width="40" height="33" src="<?= $config['cdn']; ?>/img/oro.png" alt="Oro">
				</div>
				<p><span class="tienda-accent">El VIP Oro</span> incluye 5 diamantes y 5 creditos por cada 30 minutos conectados, enable 100 especial, placa distintiva, variedad de comandos especiales y PASE DE BATALLA VIP.</p>
				<p><span class="tienda-accent">Vas a recibir:</span> 150 Creditos + 200 VIP Points<br><span class="tienda-accent">Rango:</span> VIP Oro</p>
				<button class="tienda-buy-button" type="button">Cómpralo ahora por $10</button>
			</article>

			<article class="tienda-vip-points-card">
				<header class="tienda-card-header">
					<img width="16" height="16" src="<?= $config['cdn']; ?>/img/vip-tienda.png" alt="VIP">
					<h3>Recargar VIP POINTS</h3>
				</header>
				<div class="tienda-vip-grid">
					<div class="tienda-vip-item"><span>20 Points</span><button type="button">Comprar $5</button></div>
					<div class="tienda-vip-item"><span>80 Points</span><button type="button">Comprar $5</button></div>
					<div class="tienda-vip-item"><span>200 Points</span><button type="button">Comprar $5</button></div>
					<div class="tienda-vip-item"><span>300 Points</span><button type="button">Comprar $5</button></div>
					<div class="tienda-vip-item"><span>450 Points</span><button type="button">Comprar $5</button></div>
					<div class="tienda-vip-item"><span>650 Points</span><button type="button">Comprar $5</button></div>
				</div>
			</article>
		</section>

		<aside class="tienda-sidebar">
			<article class="tienda-side-card tienda-side-balance">
				<header class="tienda-card-header">
					<img width="16" height="20" src="<?= $config['cdn']; ?>/img/user1.png" alt="Usuario">
					<h3>Tu saldo actual</h3>
				</header>
				<div class="tienda-balance-content">
					<div class="tienda-balance-avatar">
						<img class="img-fluid tienda-keko-head" width="29" height="81" src="<?= $config['cdn']; ?>/img/keko.png" alt="Avatar">
						<img class="img-fluid" width="60" height="46" src="<?= $config['cdn']; ?>/img/form.png" alt="Base avatar">
					</div>
					<div class="tienda-balance-list">
						<div><img width="17" height="20" src="<?= $config['cdn']; ?>/img/creditos-tienda.png" alt="Creditos"><span>Creditos</span><strong>0</strong></div>
						<div><img width="19" height="24" src="<?= $config['cdn']; ?>/img/diamantes-tienda.png" alt="Diamantes"><span>Diamantes</span><strong>0</strong></div>
						<div><img width="16" height="16" src="<?= $config['cdn']; ?>/img/vip-tienda.png" alt="VIP"><span>VIP POINTS</span><strong>0</strong></div>
						<div><span>Suscripcion activa</span><img width="21" height="22" src="<?= $config['cdn']; ?>/img/verificado.png" alt="Verificado"></div>
					</div>
				</div>
			</article>

			<article class="tienda-side-card tienda-side-coupon">
				<header class="tienda-card-header">
					<img width="38" height="22" src="<?= $config['cdn']; ?>/img/cupon-icono.png" alt="Cupon">
					<h3>Cupon</h3>
				</header>
				<p>Si tienes un codigo de regalo, puedes canjearlo aqui.</p>
				<input type="text" placeholder="Introduce el codigo aqui...">
				<button class="tienda-redeem-button" type="button">Canjear</button>
			</article>

			<article class="tienda-side-card tienda-side-benefits">
				<header class="tienda-card-header">
					<img width="17" height="17" src="<?= $config['cdn']; ?>/img/icon-beneficios.png" alt="Beneficios">
					<h3>Beneficios del VIP</h3>
				</header>
				<p class="tienda-side-note">Conoce todos los beneficios por ser miembro VIP.</p>
				<div class="tienda-benefit-item">
					<img width="30" height="39" src="<?= $config['cdn']; ?>/img/bn1.png" alt="Rare">
					<div><strong>Rares exclusivos</strong><span>Acceso a items unicos del catalogo VIP.</span></div>
				</div>
				<div class="tienda-benefit-item">
					<img width="39" height="39" src="<?= $config['cdn']; ?>/img/bn2.png" alt="Placas">
					<div><strong>Placas unicas</strong><span>Distintivos especiales para tu perfil.</span></div>
				</div>
				<div class="tienda-benefit-item">
					<img width="37" height="37" src="<?= $config['cdn']; ?>/img/bn3.png" alt="VIP">
					<div><strong>Miembro VIP</strong><span>Ventajas exclusivas en diferentes modulos.</span></div>
				</div>
				<p class="tienda-side-note">Los puntos se acreditan automaticamente.</p>
			</article>

			<article class="tienda-side-card tienda-side-chest">
				<header class="tienda-card-header">
					<img width="16" height="20" src="<?= $config['cdn']; ?>/img/icon-cofre.png" alt="Cofre">
					<h3>Cofre exclusivo</h3>
				</header>
				<p class="tienda-side-note">Este cofre es únicamente para los usuarios con suscripción VIP</p>
				<div class="tienda-chest-content">
					<img class="img-fluid" width="93" height="83" src="<?= $config['cdn']; ?>/img/cofre.png" alt="Cofre">
					<div>
						<strong>Recompensa aleatoria</strong>
						<span>- Puede contener un rare aleatorio.</span>
						<span>- Recompensa de 0-100 VIP POINTS.</span>
						<span>- Diferentes tipo de cofres.</span>
						<span>- Ropa y accesorios exclusivos.</span>
						<span>- Placas únicas e items próximos a salir.</span>
					</div>
				</div>
			</article>
		</aside>
	</div>
</main>

<?php require_once __DIR__ . '/layout/footer.php'; ?>