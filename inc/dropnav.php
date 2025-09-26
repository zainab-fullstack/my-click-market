            <div class="col-lg-3 d-none d-lg-block">
                <a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100" data-toggle="collapse" href="#navbar-vertical" style="height: 65px; margin-top: -1px; padding: 0 30px;">
                    <h6 class="m-0">Categories</h6>
                    <i class="fa fa-angle-down text-dark"></i>
                </a>
                <nav class="collapse show navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0" id="navbar-vertical">
                    <div class="navbar-nav w-100 overflow-hidden" style="height: 410px">
                        <?php
                        $select_cat = "SELECT * FROM cat";
                        $result_cat = $conect -> query($select_cat);
                        foreach($result_cat as $cat){?>
                            <div class="nav-item">
                            <a href="shop.php?catid=<?=$cat['id']?>" class="nav-link"><?=$cat['name']?></a>
                            <!-- <div class="dropdown-menu position-absolute bg-secondary border-0 rounded-0 w-100 m-0">
                                <?php
                                $select_brand = "SELECT * FROM brand";
                                $result_brand = $conect ->query($select_brand);

                                foreach($result_brand as $brand){?>
                                <a href="" class="dropdown-item"><?=$brand['name']?></a>
                                <?php
                                }
                                ?>
                            
                            </div> -->
                        </div>
                        <?php
                        }
                        ?>

                    </div>
                </nav>
            </div>