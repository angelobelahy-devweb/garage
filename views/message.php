<div class="admin-dashboard">
    <div class="admin-dashboard-column ">
        <a href="/?url=accueil" class="admin-dashboard-column-between-return"><i class="fas fa-arrow-left"></i></a>
        
        <div class="admin-dashboard-column-row">
            <p class="admin-dashboard-column-row-text">Veuillez nous envoyés des messages</p>
            <div class="admin-dashboard-column-row-icon-bottom"><i class="fas fa-arrow-down"></i></div>
        </div>
        <div class="admin-dashboard-column-grids">
            <div class="admin-dashboard-column-grids-bloc">
                <div class="admin-dashboard-column-grids-bloc">
                    <?php if(isset($_GET['id'])) { ?>
                    <div class="admin-dashboard-column-grids-bloc-row">
                        <div class="admin-dashboard-column-grids-bloc-row-image">
                            <img src="/uploads/image/profil/<?= $user_receiver->photo ?>" alt="" class="admin-dashboard-column-grids-bloc-row-image-img">
                        </div>
                        <div class="admin-dashboard-column-grids-bloc-row-info">
                            <h2 class="admin-dashboard-column-grids-bloc-row-info-name"><?= $user_receiver->firstname . ' ' . $user_receiver->lastname ?></h2>
                            <p class="admin-dashboard-column-grids-bloc-role">Le service client</p>
                        </div>
                    </div>
                    <!-- Formulaire d'envoye -->
                    <div class="message-bloc-center" id="controller_messages">
                        <?php foreach($messages as $user) { ?>
                            <!-- Contenue -->
                            <?php if (!empty($user->content) && $user->content != 'Un message a été supprimé') { ?>
                                <div class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user': 'message-bloc-center-admin' ?>">
                                    <p class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user-content': 'message-bloc-center-admin-content' ?>"><?= nl2br($user->content) ?></p>
                                    <span class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user-date': 'message-bloc-center-admin-date' ?>"><?= $user->createdAt ?></span>
                                    <br>
                                    <?php if($user->user_sender == $_SESSION['user']['id']) : ?>
                                    <form method="POST" action="/?url=user/delete-message" class="message-bloc-center-user-suppression">
                                        <input type="hidden" name="id" value="<?= (int)$user->message_id ?>">
                                        <input type="hidden" name="delete_type" value="content">
                                        <button type="submit" onclick="return confirm('Vous voulez vraiment supprimer ce message ?')" class="message-bloc-center-user-suppression-trash">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            <?php } ?>
                            <!-- Image -->
                            <?php if (!empty($user->image) && $user->image != 'Un message a été supprimé') { ?>
                                <div class="<?= $user->user_sender == $_SESSION['user']['id'] && $user->image != '' ? 'message-bloc-center-user': 'message-bloc-center-admin' ?>">
                                    <a href="/?url=message&id=<?= $user->user_sender == $_SESSION['user']['id'] ?
                                        $user->user_receiver : 
                                        $user->user_sender ?>&nom=<?= $user->image ?>">
                                        <img src="/uploads/image/message/<?= $user->image ?>" alt="" width="230">
                                    </a>
                                    <span class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user-date': 'message-bloc-center-admin-date' ?>"><?= $user->createdAt ?></span>
                                    <br>
                                    <?php if($user->user_sender == $_SESSION['user']['id']) : ?>
                                    <form method="POST" action="/?url=user/delete-message" class="message-bloc-center-user-suppression">
                                        <input type="hidden" name="id" value="<?= (int)$user->message_id ?>">
                                        <input type="hidden" name="delete_type" value="image">
                                        <button type="submit" onclick="return confirm('Vous voulez vraiment supprimer ce message ?')" class="message-bloc-center-user-suppression-trash">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            <?php } if (
                                            (empty($user->content) && $user->image == 'Un message a été supprimé') || 
                                            (!empty($user->content) && $user->image == 'Un message a été supprimé') ||
                                            (!empty($user->image) && $user->content == 'Un message a été supprimé') ||
                                            (empty($user->image) && $user->content == 'Un message a été supprimé')
                                            ) { ?>
                                <div class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user': 'message-bloc-center-admin' ?>">
                                    <p class="<?= $user->user_sender == $_SESSION['user']['id'] ? 'message-bloc-center-user-content': 'message-bloc-center-admin-content' ?>">Un message a été supprimer</p>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="message-bloc-bottom">
                        <textarea name="message" class="message-bloc-bottom-textarea" placeholder="Message..."></textarea>
                        <label for="photo" class="message-bloc-bottom-send">
                            <i class="fas fa-image"></i>
                        </label>
                        <input type="file" onchange="changeImage(event);" id="photo" name="images" hidden>
                        <button type="submit" name="envoye_message" class="message-bloc-bottom-send">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                        <img src="" class="message-bloc-bottom-upload-image" alt="" id="image">
                    </form>
                    <?php } ?>
                </div>
            </div>
            <div class="admin-dashboard-column-grids-bloc">
                <!-- Message -->
                <?php foreach( $lastMessages as $mess){ ?>
                <a href="/?url=message&id=<?= $sc_id->id ?>" class="admin-dashboard-column-grids-bloc-row">
                    <div class="admin-dashboard-column-grids-bloc-row-image">
                        <img src="/uploads/image/profil/<?= $mess->photo ?>" alt="Profil User" class="admin-dashboard-column-grids-bloc-row-image-img">
                    </div>
                    <div class="admin-dashboard-column-grids-bloc-row-info">
                        <h2 class="admin-dashboard-column-grids-bloc-row-info-name"><?= $mess->firstname . ' ' . $mess->lastname ?></h2>
                        <p class="admin-dashboard-column-grids-bloc-row-info-email"><?= $mess->last_message ?></p>
                    </div>
                </a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<!-- Boit modal -->
<?php if (isset($_GET['nom'])) : ?>
<div class="voirImage">
<div class="voirImage-content">
    <div class="voirImage-content-bloc">
        <a href="/?url=message&id=<?= $_GET['id'] ?>" class="voirImage-content-bloc-times">
            <i class="fas fa-times"></i>
        </a>
        <a href="/uploads/image/message/<?= htmlspecialchars($_GET['nom']) ?>"
        download class="voirImage-content-bloc-download">
            <i class="fas fa-download"></i> Enregistrer
        </a>
    </div>
    
    <div class="voirImage-content-image">
        <img class="voirImage-content-image-img" src="/uploads/image/message/<?= htmlspecialchars($_GET['nom']) ?>" alt="Image">
    </div>
    
</div>
</div>
<?php endif; ?>