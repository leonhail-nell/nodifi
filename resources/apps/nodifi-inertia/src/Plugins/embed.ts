import { useEmbed } from '@/Composables';
import queryString from 'query-string';
import { nextTick } from 'vue';

export default {
  install: async () => {
    nextTick(() => {
      const queryParameters = queryString.parse(window.location.search);
      const embed = useEmbed();

      if (queryParameters.embed && typeof queryParameters.embed === 'string') {
        embed.value = queryParameters.embed;
      }
    });
  },
};
