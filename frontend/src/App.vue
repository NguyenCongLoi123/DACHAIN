<template>
  <component :is="layout">
    <div ref="routeStage" class="route-stage">
      <router-view />
    </div>
  </component>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { gsap } from 'gsap';

const route = useRoute();
const routeStage = ref(null);
let revealObserver;

const layout = computed(() => `${route.meta.layout || 'default'}-layout`);

const animateRoute = () => {
  const stage = routeStage.value;
  if (!stage) return;

  revealObserver?.disconnect();
  const revealItems = [...stage.querySelectorAll('[data-reveal]')];
  const heroItems = revealItems.filter((item) => item.closest('.hero-section'));
  const scrollItems = revealItems.filter((item) => !item.closest('.hero-section'));
  const heroImage = stage.querySelector('.hero-visual-card .hero-image');
  const targets = [stage, ...revealItems, ...(heroImage ? [heroImage] : [])];
  gsap.killTweensOf(targets);

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    gsap.set(targets, { clearProps: 'all' });
    return;
  }

  const timeline = gsap.timeline();
  timeline.fromTo(
    stage,
    { autoAlpha: 0, y: 14 },
    { autoAlpha: 1, y: 0, duration: 0.55, ease: 'power2.out', clearProps: 'opacity,visibility,transform' },
  );

  if (heroItems.length) {
    timeline.fromTo(
      heroItems,
      { autoAlpha: 0, y: 28 },
      { autoAlpha: 1, y: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out', clearProps: 'opacity,visibility,transform' },
      0.12,
    );
  }

  if (heroImage) {
    timeline.fromTo(
      heroImage,
      { scale: 1.12 },
      { scale: 1, duration: 1.8, ease: 'power2.out', clearProps: 'transform' },
      0,
    );
  }

  if (scrollItems.length && 'IntersectionObserver' in window) {
    gsap.set(scrollItems, { autoAlpha: 0, y: 32 });
    revealObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach(({ isIntersecting, target }) => {
          if (!isIntersecting) return;
          gsap.to(target, {
            autoAlpha: 1,
            y: 0,
            duration: 0.75,
            ease: 'power3.out',
            clearProps: 'opacity,visibility,transform',
          });
          observer.unobserve(target);
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -5% 0px' },
    );
    scrollItems.forEach((item) => revealObserver.observe(item));
  } else if (scrollItems.length) {
    timeline.fromTo(
      scrollItems,
      { autoAlpha: 0, y: 24 },
      { autoAlpha: 1, y: 0, duration: 0.65, stagger: 0.08, ease: 'power3.out', clearProps: 'opacity,visibility,transform' },
      0.12,
    );
  }
};

watch(
  () => route.fullPath,
  async () => {
    await nextTick();
    animateRoute();
  },
);

onMounted(async () => {
  await nextTick();
  animateRoute();
});

onBeforeUnmount(() => {
  revealObserver?.disconnect();
  const stage = routeStage.value;
  if (!stage) return;
  gsap.killTweensOf([stage, ...stage.querySelectorAll('[data-reveal], .hero-visual-card img')]);
});
</script>