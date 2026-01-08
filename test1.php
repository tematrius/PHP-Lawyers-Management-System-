 <div style="text-align: center;">
    <?php
    require('date.php');
    $date = new Date();
    $year = date('Y');
    $dates = $date->getAll($year);
    ?>
    <div class="periods" style="margin-top: 20px;">
        <div class="year" style="font-size: 30px; color: #333; margin-bottom: 20px;">20<?php echo $year; ?></div>
        <div class="months" style="margin-bottom: 20px;">
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($date->months as $id => $mois) : ?>
                    <li style="display: inline-block; margin-right: 10px;">
                        <a href="" id="LinkMonth<?php echo $id + 1; ?>" style="text-decoration: none; color: #666; font-weight: bold;"><?php echo utf8_encode(substr(utf8_decode($mois), 0, 3)); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php $dates = current($dates); ?>
        <?php foreach ($dates as $mois => $days) : ?>
            <div class="month" id="month<?php echo $mois; ?>" style="margin-bottom: 30px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #f0f0f0;">
                            <?php foreach ($date->days as $jour) : ?>
                                <th style="padding: 10px; color: #333;"><?php echo substr($jour, 0, 3); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($days as $jour => $w) : ?>
                                <?php if ($jour == 1) : ?>
                                    <td colspan="<?php echo $w - 1; ?>" class="padding" style="background-color: #fff;"></td>
                                <?php endif; ?>
                                <td style="padding: 10px; color: #333;"><?php echo $jour; ?></td>
                                <?php if ($w == 7) : ?>
                        </tr>
                        <tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
    
</div>
