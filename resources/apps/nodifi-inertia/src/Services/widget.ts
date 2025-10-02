import { createFetch } from '@vueuse/core';

export function widgetName(): string {
  return import.meta.env.VITE_WIDGET_NAME;
}

export function dataUrl(): string {
  return import.meta.env.VITE_WIDGET_DATA_URL;
}

export function getScriptElement() {
  const el = document.querySelector(`script[data-name="${widgetName()}"]`);

  if (!el) {
    throw Error(`Could not find script tag for ${widgetName()}`);
  }

  return el;
}

export function getSecretAttribute() {
  const attribute = getScriptElement().getAttribute('data-secret');

  if (!attribute) {
    throw Error(`Could not find secret attribute`);
  }

  return attribute;
}

export function getElementAttribute() {
  const attribute = getScriptElement().getAttribute('data-element');

  if (!attribute) {
    throw Error(`Could not find element attribute`);
  }

  return attribute;
}

export const useWidgetFetch = createFetch({
  baseUrl: `${dataUrl()}widget`,
  options: {
    async beforeFetch({ options }) {
      options.headers = {
        Authorization: `Bearer ${getSecretAttribute()}`,
        Accept: 'application/json',
      };
      return { options };
    },
  },
  fetchOptions: {
    mode: 'cors',
  },
});
