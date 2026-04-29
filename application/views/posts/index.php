<?php $this->load->view('posts/header'); ?>

<div class="container" style="min-height: 80vh; margin-top: 30px; padding-bottom: 50px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="font-weight: bold; margin: 0;">All Posts</h2>
        <a href="<?php echo base_url('posts/create'); ?>" style="background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold;">+ Create New Post</a>
    </div>

    <div style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead style="background: #6f42c1; color: white;">
                <tr>
                    <th style="padding: 15px; text-align: left; width: 50px;">ID</th>
                    <th style="padding: 15px; text-align: left; width: 100px;">Image</th>
                    <th style="padding: 15px; text-align: left;">Title</th>
                    <th style="padding: 15px; text-align: left;">Author</th>
                    <th style="padding: 15px; text-align: left;">Article Preview</th>
                    <th style="padding: 15px; text-align: center; width: 200px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($posts)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #999;">No posts found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($posts as $post): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px;"><?php echo $post->id; ?></td>
                            <td style="padding: 15px;">
                                <?php if($post->image_url): ?>
                                    <img src="<?php echo $post->image_url; ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 11px;">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 15px;"><strong><?php echo htmlspecialchars($post->title); ?></strong></td>
                            <td style="padding: 15px;"><?php echo htmlspecialchars($post->author); ?></td>
                            <td style="padding: 15px;">
                                <div style="font-size: 14px; color: #666;">
                                    <?php echo htmlspecialchars(substr($post->article, 0, 50)); ?>...
                                </div>
                            </td>
                            <td style="padding: 15px; text-align: center;">
                                <div style="display: flex; gap: 5px; justify-content: center;">
                                    <a href="<?php echo base_url('posts/show/'.$post->id); ?>" style="background: #17a2b8; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;">View</a>
                                    <a href="<?php echo base_url('posts/edit/'.$post->id); ?>" style="background: #ffc107; color: #000; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;">Edit</a>
                                    <a href="<?php echo base_url('posts/delete/'.$post->id); ?>" 
                                       style="background: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; font-size: 12px;" 
                                       onclick="return confirm('Are you sure?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('posts/footer'); ?>