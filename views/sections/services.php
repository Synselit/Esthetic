<?php $services = $site['services']; ?>
<section id="services" class="section section-dark" aria-labelledby="services-title">
    <div class="container services-grid">
        <div class="section-lead" data-enter>
            <h2 id="services-title" class="section-title"><?= e($services['title']) ?></h2>
            <p id="price-note" class="section-note"><?= e($services['note']) ?></p>
        </div>
        <div data-enter>
            <table class="price-table" aria-labelledby="services-title" aria-describedby="price-note">
                <thead>
                    <tr><th scope="col">Послуга</th><th scope="col">Ціна, демо</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($services['items'] as $service): ?>
                        <tr>
                            <th scope="row">
                                <span class="service-name"><?= e($service['name']) ?></span>
                                <span class="service-description"><?= e($service['description']) ?></span>
                            </th>
                            <td><span class="price"><?= e(number_format($service['price'], 0, ',', ' ')) ?> <span class="currency">₴</span></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a class="text-link price-link" href="<?= e($site['booking']['url']) ?>">Уточнити ціни в <?= e($site['booking']['provider']) ?></a>
        </div>
    </div>
</section>
