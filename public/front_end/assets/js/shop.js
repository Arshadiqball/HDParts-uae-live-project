(function ($) {
  "use strict";

  /* Range Two Price
  -------------------------------------------------------------------------------------*/
  var rangeTwoPrice = function () {
    // if ($("#price-value-range").length > 0) {
    //   var skipSlider = document.getElementById("price-value-range");
    //   var skipValues = [
    //     document.getElementById("price-min-value"),
    //     document.getElementById("price-max-value"),
    //   ];

    //   var min = parseInt(skipSlider.getAttribute("data-min"), 10) || 0;
    //   var max = parseInt(skipSlider.getAttribute("data-max"), 10) || 10000;

    //   noUiSlider.create(skipSlider, {
    //     start: [min, max],
    //     connect: true,
    //     step: 1,
    //     range: {
    //       min: min,
    //       max: max,
    //     },
    //     format: {
    //       from: function (value) {
    //         return parseInt(value, 10);
    //       },
    //       to: function (value) {
    //         return parseInt(value, 10);
    //       },
    //     },
    //   });

    //   skipSlider.noUiSlider.on("update", function (val, e) {
    //     skipValues[e].innerText = val[e];
    //   });
    // }
  };

  /* Filter Products
  -------------------------------------------------------------------------------------*/
  var filterProducts = function () {
    // const priceSlider = document.getElementById("price-value-range");

    // const minPrice = parseInt(priceSlider.dataset.min, 10) || 0;
    // const maxPrice = parseInt(priceSlider.dataset.max, 10) || 10000;

    // const filters = {
    //   minPrice: minPrice,
    //   maxPrice: maxPrice,
    //   size: null,
    //   color: null,
    //   category: null,
    //   specialoffer: null,
    //   sale: false,
    // };

    // priceSlider.noUiSlider.on("update", function (values) {
    //   filters.minPrice = parseInt(values[0], 10);
    //   filters.maxPrice = parseInt(values[1], 10);

    //   $("#price-min-value").text(filters.minPrice);
    //   $("#price-max-value").text(filters.maxPrice);

    //   applyFilters();
    //   updateMetaFilter();
    // });

    $(".size-check").on("click",function () {
      filters.size = $(this).find(".size").text().trim();
      applyFilters();
      updateMetaFilter();
    });

    $(".color-check").on("click",function () {
      filters.color = $(this).find(".color-text").text().trim();
      applyFilters();
      updateMetaFilter();
    });

    $('input[name="category"]').on("change",function () {
     
        filters.category = $(this).attr("id");
      applyFilters();
      updateMetaFilter();
    });

    $('input[name="specialoffer"]').on("change",function () {
      filters.specialoffer = $(this).attr("id");
      applyFilters();
      updateMetaFilter();
    });

    $(".shop-sale-text").on("click",function () {
      filters.sale = !filters.sale;
      $(this).toggleClass("active", filters.sale);
      applyFilters();
      updateMetaFilter();
    });

    function updateMetaFilter() {
      const appliedFilters = $("#applied-filters");
      const metaFilterShop = $(".meta-filter-shop");
      appliedFilters.empty();

      if (filters.category) {
        appliedFilters.append(
          `<span class="filter-tag remove-tag" data-filter="category"><span class="icon-close"></span> category: ${filters.category} </span>`
        );
      }
      if (filters.specialoffer) { 
        appliedFilters.append(
          `<span class="filter-tag remove-tag" data-filter="specialoffer"><span class="icon-close"></span>specialoffer: ${filters.specialoffer}</span>`
        );
      }
      if (filters.minPrice > minPrice || filters.maxPrice < maxPrice) {
        appliedFilters.append(
          `<span class="filter-tag remove-tag" data-filter="price"><span class="icon-close"></span>Price: AED${filters.minPrice} - AED${filters.maxPrice}</span>`
        );
      }
      if (filters.color) {
        appliedFilters.append(
          `<span class="filter-tag remove-tag " data-filter="color"><span class="icon-close"></span>Color: ${filters.color}</span>`
        );
      }
      if (filters.size) {
        appliedFilters.append(
          `<span class="filter-tag remove-tag" data-filter="size"><span class="icon-close"></span>Size: ${filters.size}</span>`
        );
      }
      if (filters.sale) {
        appliedFilters.append(
          `<span class="filter-tag on-sale d-none remove-tag" data-filter="sale">On Sale <span class="icon-close"></span></span>`
        );
      }

      const hasFiltersApplied = appliedFilters.children().length > 0;
      metaFilterShop.toggle(hasFiltersApplied);

      $("#remove-all").toggle(hasFiltersApplied);
    }

    $("#applied-filters").on("click", ".remove-tag", function () {
      const filterType = $(this).data("filter");

      if (filterType === "size") {
        filters.size = null;
        $(".size-check").removeClass("active");
      }
      if (filterType === "color") {
        filters.color = null;
        $(".color-check").removeClass("active");
      }
      if (filterType === "category") {
        filters.category = null;
        $('input[name="category"]').prop("checked", false);
      }
      if (filterType === "specialoffer") {
        filters.specialoffer = null; 
        $('input[name="specialoffer"]').prop("checked", false);
      }
      if (filterType === "price") {
        filters.minPrice = minPrice;
        filters.maxPrice = maxPrice;
        priceSlider.noUiSlider.set([minPrice, maxPrice]);
      }

      if (filterType === "sale") {
        filters.sale = false;
        $(".shop-sale-text").removeClass("active");
      }

      applyFilters();
      updateMetaFilter();
    });

    $("#remove-all,#reset-filter").on("click",function () {
      filters.size = null;
      filters.color = null;
      filters.category = null;
      filters.specialoffer = null;
      filters.minPrice = minPrice;
      filters.maxPrice = maxPrice;
      filters.sale = false;

      $(".shop-sale-text").removeClass("active");
      $('input[name="brand"]').prop("checked", false);
      $('input[name="category"]').prop("checked", false);
      $(".size-check, .color-check").removeClass("active");
      priceSlider.noUiSlider.set([minPrice, maxPrice]);

      applyFilters();
      updateMetaFilter();
    });

    $(".reset-price").on("click", function () {
      filters.minPrice = minPrice;
      filters.maxPrice = maxPrice;
      priceSlider.noUiSlider.set([minPrice, maxPrice]);
      applyFilters();
      updateMetaFilter();
    });

  function applyFilters() {
  let visibleProductCountGrid = 0;
  let visibleProductCountList = 0;

  $(".wrapper-shop .card-product").each(function () {
    const product = $(this);
    let showProduct = true;

    const priceText = product.find(".price-new").text().replace("AED", "");
    const price = parseFloat(priceText);

    if (price < filters.minPrice || price > filters.maxPrice) {
      showProduct = false;
    }

    if (filters.size && !product.find(`.size-item:contains('${filters.size}')`).length) {
      showProduct = false;
    }

    if (filters.color && !product.find(`.color-swatch:contains('${filters.color}')`).length) {
      showProduct = false;
    }

    if (filters.category && filters.category !== product.data("category")) {
      showProduct = false;
    }

    if (filters.sale && !product.find(".on-sale-wrap").length) {
      showProduct = false;
    }

    if (filters.specialoffer && filters.specialoffer !== product.attr("data-specialoffer")) {
      showProduct = false;
    }

    product.toggle(showProduct);

    if (showProduct) {
      if (product.hasClass("grid")) visibleProductCountGrid++;
      if (product.hasClass("style-list")) visibleProductCountList++;
    }
  });

  $("#product-count-grid").html(
    `<span class="count">${visibleProductCountGrid}</span> ${
      visibleProductCountGrid === 1 ? "Product" : "Products"
    } found`
  );

  $("#product-count-list").html(
    `<span class="count">${visibleProductCountList}</span> ${
      visibleProductCountList === 1 ? "Product" : "Products"
    } found`
  );

  // ✅ Show/hide "No products found" message
  if (visibleProductCountGrid === 0 && visibleProductCountList === 0) {
    $("#no-products-found").show();
  } else {
    $("#no-products-found").hide();
  }

  updateLastVisibleItem();

  if (visibleProductCountGrid >= 12 || visibleProductCountList >= 12) {
    $("#gridLayout .wg-pagination, #gridLayout .tf-loading").show();
  } else {
    $(".wrapper-shop .wg-pagination,.wrapper-shop .tf-loading").hide();
  }
}

    function updateLastVisibleItem() {
      setTimeout(() => {
        $(".card-product.style-list").removeClass("last");
        const lastVisible = $(".card-product.style-list:visible").last();
        if (lastVisible.length > 0) {
          lastVisible.addClass("last");
        }
      }, 50);
    }
  };
  
  /* Filter Sort
  -------------------------------------------------------------------------------------*/
function filterSort() {
    const productsContainer = $("#gridLayout");
    const originalProducts = productsContainer.find(".card-product").clone();
    const pagination = productsContainer.find(".wg-pagination").clone();

    $(".select-item").on("click", function () {
        const sortValue = $(this).data("sort-value");

        // Update active class and label
        $(".select-item").removeClass("active");
        $(this).addClass("active");
        $(".text-sort-value").text($(this).find(".text-value-item").text());

        let sortedProducts = originalProducts.clone();
        let productsArray = sortedProducts.get();

        // Remove pagination before sorting
        productsContainer.find(".wg-pagination").remove();

        switch (sortValue) {
            case "most-relevance": // default order
            case "most-relevance":
                // Original order
                productsContainer.empty().append(originalProducts.clone());
                break;

            case "price-low-high":
                productsArray.sort((a, b) => extractPrice(a) - extractPrice(b));
                productsContainer.empty().append(productsArray);
                break;

            case "price-high-low":
                productsArray.sort((a, b) => extractPrice(b) - extractPrice(a));
                productsContainer.empty().append(productsArray);
                break;

            case "a-z":
                productsArray.sort((a, b) => getName(a).localeCompare(getName(b)));
                productsContainer.empty().append(productsArray);
                break;

            case "z-a":
                productsArray.sort((a, b) => getName(b).localeCompare(getName(a)));
                productsContainer.empty().append(productsArray);
                break;

            case "most-recent":
                productsArray.sort((a, b) => {
                    return new Date($(b).data("created")) - new Date($(a).data("created"));
                });
                productsContainer.empty().append(productsArray);
                break;

            case "most-rated":
                productsArray.sort((a, b) => {
                    return parseFloat($(b).data("rating") || 0) - parseFloat($(a).data("rating") || 0);
                });
                productsContainer.empty().append(productsArray);
                break;

            default:
                productsContainer.empty().append(originalProducts.clone());
        }

        // Rebind events
        bindProductEvents();
        updateProductCount();

        // Add pagination back if needed
        if ($("#gridLayout .card-product").length >= 12) {
            productsContainer.append(pagination.clone());
        }
    });

    function extractPrice(productEl) {
        const priceText = $(productEl).find(".price-new").text().replace("AED", "").replace(",", "").trim();
        return parseFloat(priceText) || 0;
    }

    function getName(productEl) {
        return $(productEl).find(".name-product.link.text-md").text().trim().toLowerCase();
    }

    function updateProductCount() {
        const count = $("#gridLayout .card-product").length;
        $("#product-count-grid").text(`${count} product${count !== 1 ? "s" : ""} found`);
    }

    function bindProductEvents() {
        $(".color-swatch").off("click mouseover").on("click mouseover", function () {
            const swatchImg = $(this).find("img").attr("src");
            const productCard = $(this).closest(".card-product");
            productCard.find(".img-product").attr("src", swatchImg);
            productCard.find(".color-swatch.active").removeClass("active");
            $(this).addClass("active");
        });

        $(".size-box").off("click").on("click", ".size-item", function () {
            $(this).siblings().removeClass("active");
            $(this).addClass("active");
        });
    }

    // Initial bind
    bindProductEvents();
    updateProductCount();
}


  /* Loading product 
  -------------------------------------------------------------------------------------*/ 
  var loadProduct = function () {
    const gridInitialItems = 8;
    const listInitialItems = 4;
    const gridItemsPerPage = 4;
    const listItemsPerPage = 2;

    let listItemsDisplayed = listInitialItems;
    let gridItemsDisplayed = gridInitialItems;
    let scrollTimeout;

    function hideExtraItems(layout, itemsDisplayed) {
      layout.find(".loadItem").each(function (index) {
        if (index >= itemsDisplayed) {
          $(this).addClass("hidden");
        }
      });
      if (layout.is("#listLayout")) updateLastVisible(layout);
    }

    function showMoreItems(layout, itemsPerPage, itemsDisplayed) {
      const hiddenItems = layout.find(".loadItem.hidden");

      setTimeout(function () {
        hiddenItems.slice(0, itemsPerPage).removeClass("hidden");
        if (layout.is("#listLayout")) updateLastVisible(layout);
        checkLoadMoreButton(layout);
      }, 600);

      return itemsDisplayed + itemsPerPage;
    }

    function updateLastVisible(layout) {
      layout.find(".loadItem").removeClass("last-visible");
      layout
        .find(".loadItem")
        .not(".hidden")
        .last()
        .addClass("last-visible");
    }
    function checkLoadMoreButton(layout) {
      if (layout.find(".loadItem.hidden").length === 0) {
        if (layout.is("#listLayout")) {
          $("#loadMoreListBtn").hide();
          $("#infiniteScrollList").hide();
        } else if (layout.is("#gridLayout")) {
          $("#loadMoreGridBtn").hide();
          $("#infiniteScrollGrid").hide();
        }
      }
    }

    hideExtraItems($("#listLayout"), listItemsDisplayed);
    hideExtraItems($("#gridLayout"), gridItemsDisplayed);

    $("#loadMoreListBtn").on("click", function () {
      listItemsDisplayed = showMoreItems(
        $("#listLayout"),
        listItemsPerPage,
        listItemsDisplayed
      );
    });



    $("#loadMoreGridBtn").on("click", function () {
      gridItemsDisplayed = showMoreItems(
        $("#gridLayout"),
        gridItemsPerPage,
        gridItemsDisplayed
      );
    });

    // Infinite Scrolling
    function onScroll() {
      clearTimeout(scrollTimeout);
      scrollTimeout = setTimeout(function () {
        const infiniteScrollList = $("#infiniteScrollList");
        const infiniteScrollGrid = $("#infiniteScrollGrid");

        if (
          infiniteScrollList.is(":visible") &&
          isElementInViewport(infiniteScrollList)
        ) {
          listItemsDisplayed = showMoreItems(
            $("#listLayout"),
            listItemsPerPage,
            listItemsDisplayed
          );
        }

        if (
          infiniteScrollGrid.is(":visible") &&
          isElementInViewport(infiniteScrollGrid)
        ) {
          gridItemsDisplayed = showMoreItems(
            $("#gridLayout"),
            gridItemsPerPage,
            gridItemsDisplayed
          );
        }
      }, 300);
    }
    function isElementInViewport(el) {
      const rect = el[0].getBoundingClientRect();
      return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <=
        (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <=
        (window.innerWidth || document.documentElement.clientWidth)
      );
    }
    $(window).on("scroll", onScroll);
  };

    /* Handle Dropdown Filter 
  -------------------------------------------------------------------------------------*/   
  var handleDropdownFilter = function () {
    if (".wrapper-filter-dropdown".length > 0) {
      $(".btn-filterDropdown").click(function (event) {
        event.stopPropagation();
        $(".filter-drawer-wrap").toggleClass("show");
        $(this).toggleClass("active");
        var icon = $(this).find(".icon");
        if ($(this).hasClass("active")) {
          icon.removeClass("icon-filter").addClass("icon-close");
        } else {
          icon.removeClass("icon-close").addClass("icon-filter");
        }
        if ($(window).width() <= 1199) {
          $(".overlay-filter").addClass("show");
        }
      });
      $(document).click(function (event) {
        if (!$(event.target).closest(".wrapper-filter-dropdown").length) {
          $(".filter-drawer-wrap").removeClass("show");
          $(".btn-filterDropdown").removeClass("active");
          $(".btn-filterDropdown .icon")
            .removeClass("icon-close")
            .addClass("icon-filter");
        }
      });
      $(".close-filter ,.overlay-filter").click(function () {
        $(".filter-drawer-wrap").removeClass("show");
        $(".btn-filterDropdown").removeClass("active");
        $(".btn-filterDropdown .icon")
          .removeClass("icon-close")
          .addClass("icon-filter");
        $(".overlay-filter").removeClass("show");
      });
    }
  };

  




  $(function () {
    rangeTwoPrice();
    filterProducts();
    filterSort();
    // swLayoutShop();
    loadProduct();
    handleDropdownFilter();
  });


  
})(jQuery);
