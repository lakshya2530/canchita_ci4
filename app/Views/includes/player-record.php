<div class="plbshove">
  <div class="hovim">
    <img src="<?php echo base_url()?>assets/images/pl4.jpg" alt="img">
  </div>
  <div class="hovimtab">
    <table border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td><?php echo $this->lang->line('Minutes_Played');?></td>
        <td style="width:18%;"><span class="rt"><?= $pr->played_time; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Goals_Scored');?></td>
        <td><span class="rt"><?= $pr->goals; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Corner_Kicks_taken');?></td>
        <td><span class="rt"><?= $pr->corner_kick; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Total_Fouls');?></td>
        <td><span class="rt"><?= $pr->tot_foul; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Total_Time_Fouls');?></td>
        <td><span class="rt"><?= $pr->tot_time_foul; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Goals_on_Target');?></td>
        <td><span class="rt"><?= $pr->goal_on_target; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Goals_Associated');?></td>
        <td><span class="rt"><?= $pr->goal_associated; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Perfect_Passes');?></td>
        <td><span class="rt"><?= $pr->perfect_passed; ?></span></td>
      </tr>
      <tr>
        <td><?php echo $this->lang->line('Shots_on_Target');?></td>
        <td><span class="rt"><?= $pr->shot_on_target; ?></span></td>
      </tr>
    </table>

  </div>
</div>
