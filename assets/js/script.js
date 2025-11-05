document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".slider-wrapper");

  sliders.forEach((sliderWrapper) => {
    const contentSlider = sliderWrapper.querySelector(".content-slider");
    const images = sliderWrapper.querySelectorAll(".produit-image");
    const totalImages = images.length;
    let index = 0;

    function updateSlider() {
      contentSlider.style.transform = `translateX(-${index * 100}%)`;
    }

    sliderWrapper
      .querySelector(".slider-btn.left")
      .addEventListener("click", () => {
        index = (index - 1 + totalImages) % totalImages;
        updateSlider();
      });

    sliderWrapper
      .querySelector(".slider-btn.right")
      .addEventListener("click", () => {
        index = (index + 1) % totalImages;
        updateSlider();
      });
  });
});
