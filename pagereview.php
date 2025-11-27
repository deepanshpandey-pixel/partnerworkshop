<style>
.total-like-user-main a {
    display: inline-block;
    margin: 0 -17px 0 0;
}
.total-like {
    border: 1px solid;
    border-radius: 50px;
    display: inline-block;
    font-weight: 500;
    height: 34px;
    line-height: 33px;
    padding: 0 13px;
    vertical-align: top;
}
.restaurant-detailed-ratings-and-reviews hr {
    margin: 0 -24px;
}
.graph-star-rating-header .star-rating {
    font-size: 17px;
}
.progress {
    background: #f2f4f8 none repeat scroll 0 0;
    border-radius: 0;
    height: 30px;
}
.rating-list {
    display: inline-flex;
    margin-bottom: 15px;
    width: 100%;
}
.rating-list-left {
    height: 16px;
    line-height: 29px;
    width: 10%;
}
.rating-list-center {
    width: 80%;
}
.rating-list-right {
    line-height: 29px;
    text-align: right;
    width: 10%;
}
.restaurant-slider-pics {
    bottom: 0;
    font-size: 12px;
    left: 0;
    z-index: 999;
    padding: 0 10px;
}
.restaurant-slider-view-all {
    bottom: 15px;
    right: 15px;
    z-index: 999;
}
.offer-dedicated-nav .nav-link.active,
.offer-dedicated-nav .nav-link:hover,
.offer-dedicated-nav .nav-link:focus {
    border-color: #3868fb;
    color: #3868fb;
}
.offer-dedicated-nav .nav-link {
    border-bottom: 2px solid #fff;
    color: #000000;
    padding: 16px 0;
    font-weight: 600;
}
.offer-dedicated-nav .nav-item {
    margin: 0 37px 0 0;
}
.restaurant-detailed-action-btn {
    margin-top: 12px;
}
.restaurant-detailed-header-right .btn-success {
    border-radius: 3px;
    height: 45px;
    margin: -18px 0 18px;
    min-width: 130px;
    padding: 7px;
}
.text-black {
    color: #000000;
}
.icon-overlap {
    bottom: -23px;
    font-size: 74px;
    opacity: 0.23;
    position: absolute;
    right: -32px;
}
.menu-list img {
    width: 41px;
    height: 41px;
    object-fit: cover;
}
.restaurant-detailed-header-left img {
    width: 88px;
    height: 88px;
    border-radius: 3px;
    object-fit: cover;
    box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075)!important;
}
.reviews-members .media .mr-3 {
    width: 56px;
    height: 56px;
    object-fit: cover;
}
.rounded-pill {
    border-radius: 50rem!important;
}
.total-like-user {
    border: 2px solid #fff;
    height: 34px;
    box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075)!important;
    width: 34px;
}
.total-like-user-main a {
    display: inline-block;
    margin: 0 -17px 0 0;
}
.total-like {
    border: 1px solid;
    border-radius: 50px;
    display: inline-block;
    font-weight: 500;
    height: 34px;
    line-height: 33px;
    padding: 0 13px;
    vertical-align: top;
}
.restaurant-detailed-ratings-and-reviews hr {
    margin: 0 -24px;
}
.graph-star-rating-header .star-rating {
    font-size: 17px;
}
.progress {
    background: #f2f4f8 none repeat scroll 0 0;
    border-radius: 0;
    height: 30px;
}
.rating-list {
    display: inline-flex;
    margin-bottom: 15px;
    width: 100%;
}
.rating-list-left {
    height: 16px;
    line-height: 29px;
    width: 10%;
}
.rating-list-center {
    width: 80%;
}
.rating-list-right {
    line-height: 29px;
    text-align: right;
    width: 10%;
}
.restaurant-slider-pics {
    bottom: 0;
    font-size: 12px;
    left: 0;
    z-index: 999;
    padding: 0 10px;
}
.restaurant-slider-view-all {
    bottom: 15px;
    right: 15px;
    z-index: 999;
}

.progress {
    background: #f2f4f8 none repeat scroll 0 0;
    border-radius: 0;
    height: '30px';
}
.start-inactive
{
    color:grey;
}
.commentDiv{
    overflow-y: scroll;
    max-height: 300px;
    overflow-x: hidden;
}
    </style>

<section class="mt-4">
<div class="col-md-12">
    <div class="offer-dedicated-body-left">
        <div class="tab-content" id="pills-tabContent">
           

            <div class="tab-pane fade active show" id="pills-reviews" role="tabpanel" aria-labelledby="pills-reviews-tab">
               
                <div class="bg-white rounded shadow-sm p-1 mb-2 clearfix graph-star-rating">
                    <h5 class="mb-0 mb-2">Ratings and Reviews</h5>
                    <div class="graph-star-rating-header">
                        <div class="star-rating">
                        <?php echo startRatingWithHalfHtml($rating);?>
                            
                            <b class="text-black ml-2"><?php echo $totalReview;?></b>
                        </div>
                        <p class="text-black mb-2 mt-2">Rated <?php echo round($rating,1);?> out of 5</p>
                    </div>


                    <!-- <div class="graph-star-rating-body">
                        <div class="rating-list">
                            <div class="rating-list-left text-black">
                                5 Star
                            </div>
                            <div class="rating-list-center">
                                <div class="progress">
                                    <div style="width: 56%" aria-valuemax="5" aria-valuemin="0" aria-valuenow="5" role="progressbar" class="progress-bar bg-primary">
                                        <span class="sr-only">80% Complete (danger)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-list-right text-black">56%</div>
                        </div>
                        <div class="rating-list">
                            <div class="rating-list-left text-black">
                                4 Star
                            </div>
                            <div class="rating-list-center">
                                <div class="progress">
                                    <div style="width: 23%" aria-valuemax="5" aria-valuemin="0" aria-valuenow="5" role="progressbar" class="progress-bar bg-primary">
                                        <span class="sr-only">80% Complete (danger)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-list-right text-black">23%</div>
                        </div>
                        <div class="rating-list">
                            <div class="rating-list-left text-black">
                                3 Star
                            </div>
                            <div class="rating-list-center">
                                <div class="progress">
                                    <div style="width: 11%" aria-valuemax="5" aria-valuemin="0" aria-valuenow="5" role="progressbar" class="progress-bar bg-primary">
                                        <span class="sr-only">80% Complete (danger)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-list-right text-black">11%</div>
                        </div>
                        <div class="rating-list">
                            <div class="rating-list-left text-black">
                                2 Star
                            </div>
                            <div class="rating-list-center">
                                <div class="progress">
                                    <div style="width: 2%" aria-valuemax="5" aria-valuemin="0" aria-valuenow="5" role="progressbar" class="progress-bar bg-primary">
                                        <span class="sr-only">80% Complete (danger)</span>
                                    </div>
                                </div>
                            </div>
                            <div class="rating-list-right text-black">02%</div>
                        </div>
                    </div> -->


                  
                </div>
                
                <div class="bg-white rounded shadow-sm p-1 mb-4 restaurant-detailed-ratings-and-reviews commentDiv">
                    <!-- <a href="#" class="btn btn-outline-primary btn-sm float-right">Top Rated</a> -->
                    <h5 class="mb-1">All Ratings and Reviews</h5>
                    
                    
                    <?php 
                    $firstTwoRemarks = array_splice($storeReviewsArray,0,2);
                    
                    foreach($firstTwoRemarks as $storeRev){ ?>
                    <div class="reviews-members pt-4 pb-4">
                        <div class="media">
                            <a href="#"><img alt="Generic placeholder image" src="<?php echo $storeRev['reviewer']['profilePhotoUrl'];?>" class="mr-3 rounded-pill"></a>
                            <div class="media-body">
                                <div class="reviews-members-header">
                                    <span class="star-rating float-right">
                                        <?php echo startRatingHtml($storeRev['starRating']);?>
                                         
                                          </span>
                                    <h6 class="mb-1"><a class="text-black" href="#"><?php echo $storeRev['reviewer']['displayName'];?></a></h6>
                                    <p class="text-gray"><?php echo date('D, d M Y',strtotime($storeRev['createTime']));?></p>
                                </div>
                                <div class="reviews-members-body">
                                    <p>
                                    <?php echo isset($storeRev['reviewReply'])? '<i class="fa fa-reply"></i>'.$storeRev['reviewReply']['comment']:'';?>        
                                </p>
                                </div>
                             
                            </div>
                        </div>
                    </div>
                    <hr>
<?php }  ?>


<div class="d-none " id="restOfReview">
<?php
if(count($storeReviewsArray)>0){
foreach($storeReviewsArray as $storeRev1){ ?>
                    <div class="reviews-members pt-4 pb-4">
                        <div class="media">
                            <a href="#"><img alt="Generic placeholder image" src="<?php echo $storeRev1['reviewer']['profilePhotoUrl'];?>" class="mr-3 rounded-pill"></a>
                            <div class="media-body">
                                <div class="reviews-members-header">
                                    <span class="star-rating float-right">
                                        <?php echo startRatingHtml($storeRev1['starRating']);?>
                                         
                                          </span>
                                    <h6 class="mb-1"><a class="text-black" href="#"><?php echo $storeRev1['reviewer']['displayName'];?></a></h6>
                                    <p class="text-gray"><?php echo date('D, d M Y',strtotime($storeRev1['createTime']));?></p>
                                </div>
                                <div class="reviews-members-body">
                                    <p>
                                   <i class="fa fa-reply"></i> <?php echo $storeRev1['reviewReply']['comment'];?>        
                                </p>
                                </div>
                             
                            </div>
                        </div>
                    </div>
                    <hr>
<?php }  } ?>
</div>

                   
                </div>
                <?php
if(count($storeReviewsArray)>0){ ?>
                <a class="text-center w-100 d-block mt-4 font-weight-bold" href="javascript:void(0);" onClick="showHideAllReview(this)">See All Reviews</a>
<?php } ?>
            </div>
        </div>
    </div>
</div>
                                </section>

                                
                                
                                <script>

function showHideAllReview(node)
{
if($(node).text() == 'See All Reviews')
{
    $(node).text('Reviews');
}
    $('#restOfReview').toggleClass('d-none');

}

</script>