import { TypeOfNodifiIntegrations } from '../types';

export const useEmbed = () => {
  const queryEmbed = new URLSearchParams(window.location.search).get('embed')?.replace(/"/g, '');
  const storageEmbed = window.sessionStorage.getItem('embed')?.replace(/"/g, '');

  const embedValue = queryEmbed || storageEmbed;

  return {
    embed: embedValue,
    isContext: (context: TypeOfNodifiIntegrations): boolean => embedValue === context,
  };
};
