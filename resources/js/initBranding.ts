import { Colour } from '@positivegroup/nodifi-component-library';
import { Tenant } from './Composables/types';

export default function (tenant: Tenant['data']) {
  Colour.setPrimary(tenant.theme.primary_colour);
  Colour.setSecondary(tenant.theme.secondary_colour);
  Colour.setTertiary(tenant.theme.tertiary_colour);
}
