import { useLocation } from 'react-router-dom';
import { TypeOfNodifiIntegrations } from '../types';

export const useEmbed = () => {
  const location = useLocation();
  const queryEmbed = new URLSearchParams(location.search).get('embed')?.replace(/"/g, '');
  const storageEmbed = window.sessionStorage.getItem('embed')?.replace(/"/g, '');

  const embedValue = queryEmbed || storageEmbed;

  return {
    embed: embedValue,
    isContext: (context: TypeOfNodifiIntegrations): boolean => embedValue === context,
  };
};
