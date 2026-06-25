<?php require_once($_SERVER['DOCUMENT_ROOT'].'/config/Database.php');?>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/models/object/users/profileModel.php');?>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/include/head.php');?>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/include/nav.php');?>
<main class="main-min-height">
    <div class="container">
        <div class="author-header mb20 radius8 main-shadow main-bg full-widget-sm">
            <div class="page-cover td-load-anhbia">
                <img data-fancybox class="lazyload fit-cover user-cover user-cover-id-<?=$author['user_id']?>"
                    src="/<?=__IMG__?>/users/anh-bia/<?=isset($author['anhbia'])?$author['anhbia']:'cover-default.png?user_id='.$author['user_id']?>"
                    data-src="/<?=__IMG__?>/users/anh-bia/<?=isset($author['anhbia'])?$author['anhbia']:'cover-default.png?user_id='.$author['user_id']?>"
                    alt="<?=THANHDIEU($author['hovaten'])?>">
                <div class="abs-center right-bottom box-body cover-btns">
                    <span class="dropup pull-right">
                        <a href="javascript:;" class="item mr3 toggle-radius" data-toggle="dropdown">
                            <i class="icon ri-more-line"></i>
                        </a>
                        <ul class="dropdown-menu">
                        <li>
                         <a td-cover="view-profile" class="user-details-link" href="javascript:;">
                            <i class="ri-user-search-line mr3"></i>
                                    Xem thông tin đầy đủ
                                </a>
                            </li>
                            <?php if(isset($user)&&isset($user['user_id'])&&$author['user_id']==$user['user_id']){?>
                            <li>
                                <a td-cover="edit-cover" class="anhbia-set-link" href="javascript:;">
                                    <i class="fa fa-camera mr3" aria-hidden="true"></i>
                                    Chỉnh sửa ảnh bìa
                                </a>
                            </li>
                            <?php } else {?>
                            <li>
                                <a td-cover="report" data-toggle="<?=isset($taikhoan) && $taikhoan === $_SESSION['taikhoan'] ? $ReportStatus : 'signin-loader' ?>"
                                data-report-url="<?=$actual_link?>"
                                data-report-username="/profile/@<?=$author['username'];?>"
                                data-report-hovaten="<?=$author['hovaten'];?>"
                                data-report-avatar="/<?=__IMG__?>/users/<?=$author['avatar'];?>">
                                    <i class="ri-spam-line mr3"></i>
                                    Báo cáo tài khoản
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                    </span>
                </div>
            </div>
            <div class="header-content">
                <div class="flex header-info relative hh">
                    <div class="flex0 header-avatar">
                        <div class="hover-show relative">
                            <span class="avatar-img td-load-avatar">
                                <img data-fancybox
                                    alt="<?=THANHDIEU($author['hovaten'])?>-<?=$TD->Setting('name-site')?>"
                                    src="/<?=__IMG__.'/users/'.$author['avatar']?>"
                                    data-src="/<?=__IMG__.'/users/'.$author['avatar']?>"
                                    class="lazyload avatar avatar-id-<?=$author['user_id']?>">
                                <?=ShowPlans::TD($author['username']);?>
                            </span>
                        </div>
                    </div>
                    <div class="flex1">
                        <div class="em12 name">
                            <name class="flex ac flex1">
                                <div class="display-name text-ellipsis"><?=THANHDIEU($author['hovaten']);?></div>
                                <?=WSInfoProfileShow::TD($author);?>
                            </name>
                            </span>
                        </div>
                        <div class="user-identity flex ac hh">
                        <?=$isVerify->TD($author['username'])?>
                            <?php if (strtolower($author['rank']) === 'admin') { ?>
                            <span class="badg c-green" data-toggle="tooltip"
                                data-original-title="Người có quyền lực cao nhất cũng là ban quản trị tại <?=$TD->Setting('name-site')?>"><i
                                    class="ri-admin-line"></i> Quản Trị Viên</span>
                            <?php } elseif (strtolower($author['rank']) === 'partner') { ?>
                            <span class="badg c-cyan" data-toggle="tooltip"
                                data-original-title="Đối tác chính thức của <?=$TD->Setting('name-site')?>"><i
                                    class="ri-shield-user-line"></i> Đối Tác</span>
                            <?php } elseif (strtolower($author['rank']) === 'support') { ?>
                            <span class="badg c-purple" data-toggle="tooltip"
                                data-original-title="Chuyên gia hỗ trợ cho <?=$TD->Setting('name-site')?>"><i
                                    class="ri-user-heart-line"></i> Hỗ Trợ Viên</span>
                            <?php }?>
                            <?=ShowPlans::TD($author['username'],2);?>
                        </div>
                        <div class="mt6 desc muted-2-color"><?=THANHDIEU($author['tieusu']);?></div>
                    </div>
                    <div class="header-btns flex0 flex ac">
                    <?php if (isset($user) && isset($user['user_id']) && $author['user_id'] == $user['user_id']) { ?>
                        <a href="/user/" class="but c-blue ml10 pw-1em radius">
                            <i class="ri-user-line"></i> Trang cá nhân của tôi
                        </a>
                        <?php } else {?>
                        <a href="javascript:;" data-action="follow_user"
                            class="but jb-pink ml10 pw-1em <?=$class_follow?>" data-pid="<?=$author['user_id']?>"
                            data-puser="<?=$author['username']?>">
                            <count>
                                <?= $is_following ? '<i class="ri-user-follow-line"></i> Đang theo dõi' : '<i class="ri-user-add-line"></i> Theo dõi' ?>
                            </count>
                        </a>
                        <?php if(!isMobile()):?>
                        <a data-class="full-sm" class="but jb-blue ml10 pw-1em <?=$class_chat?>" href="javascript:;">
                            <i class="ri-chat-1-line mr3"></i>Nhắn tin
                        </a>
                        <?php endif?>
                        <?php }?>
                    </div>
                </div>
            </div>
        </div>
        <div class="fluid-widget"></div>
        <div class="author-tab zib-widget">
            <div class="affix-header-sm" offset-top="3">
                <ul class="list-inline scroll-x mini-scrollbar td-tab-profile tab-nav-theme">
                    <li class="active">
                        <a data-target-td="#author-tab-post">Sản Phẩm
                            <count class="opacity8 ml3">
                                <?=$UserStats->Post(THANHDIEU($author['username']),1)?>
                            </count>
                        </a>
                    </li>
                    <!-- <li>
                        <a data-route-tab="?ws_tab=comment" href="?ws_tab=comment"
                        data-target-td="#author-tab-comment">Bình Luận <count
                          3=49/6      class="opacity8 ml3"><?=$UserStats->Comment(THANHDIEU($author['username']))?>
                            </count>
                        </a>
                    </li> -->
                    <li>
                        <a data-target-td="#author-tab-follow">Theo
                            Dõi <count class="opacity8 ml3">
                                <?=UserTotalFollowing::TD($author['username'])?>
                            </count>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content main-tab-content">
                <div class="ajaxpager td-profile tab-pane fade in active" id="author-tab-post">
                    <div class="ajax-item flex ac jsb mb10 px12-sm">
                        <div class="scroll-x mini-scrollbar mr10">
                            <a href="javascript:;" class="post-approved badg mr6" data-xetduyet="1">Tổng Sẩn Phẩm <count class="ml3 em09">
                                    <?=$UserStats->Post(THANHDIEU($author['username']),1)?></count>
                            </a>
                            <?php if ($author['username'] === $taikhoan) {?>
                            <a class="post-pending but mr6" data-xetduyet="2">Chờ
                                Duyệt <count class="ml3 em09"><?=$UserStats->Post(THANHDIEU($author['username']),2)?></count>
                            </a>
                            <a class="post-hided but mr6" data-xetduyet="0">Bị Ẩn
                                <count class="ml3 em09"><?=$UserStats->Post(THANHDIEU($author['username']),0)?></count>
                            </a>
                            <?php }?>
                        </div>
                        <div class="dropdown td-loader-order flex0 pull-right">
                            <a href="javascript:;" class="but td-xeptheo" data-toggle="dropdown">Xếp theo <i
                                    class="ml6 fa fa-caret-down opacity5"></i>
                            </a>
                            <ul class="dropdown-menu td-dropdown">
                                <li>
                                    <a href="javascript:;" data-orderby="date">Ngày đăng mới nhất</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-orderby="modified">Cập nhật mới nhất</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-orderby="views">Lượt xem nhiều nhất</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-orderby="like">Lượt like nhiều nhất</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-orderby="comment_count">Lượt comment nhiều
                                        nhất</a>
                                </li>
                                <li>
                                    <a href="javascript:;" data-orderby="buy_count">Lượt mua nhiều nhất</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div id="product-list-2"><noscript>
                        <div class="f-not-found"><img src="/<?=__IMG__?>/icon/no-found.png">
                        <p class="mt20 em09 muted-3-color separator">Không tìm thấy nội dung nào</p>
                        </div>
                    </noscript>
                </div>
                <div class="pagenav ajax-pag" style="display:none;"></div>
            </div>
            <div>
                
            </div>
                <div class="ajaxpager tab-pane fade text-center" id="author-tab-follow"><noscript>
                        <div class="f-not-found"><img src="/<?=__IMG__?>/icon/no-found.png">
                            <p class="mt20 em09 muted-3-color separator">Không tìm thấy nội dung nào</p>
                        </div>
                    </noscript>
                </div>
            </div>
        </div>
    </div>
</div>
</main>
<?php require_once($_SERVER['DOCUMENT_ROOT'].'/include/foot.php');?>