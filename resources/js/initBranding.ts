import { Colour } from '@positivegroup/nodifi-component-library';

export default function (theme: App.Data.TenantThemeData) {
  Colour.setPrimary(theme.primaryColour);
  Colour.setSecondary(theme.secondaryColour);
  Colour.setTertiary(theme.tertiaryColour);
}
