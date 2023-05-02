import { Icon, IconList } from '@positivegroup/nodifi-component-library/src/services/icon';
import { Logo, LogoList } from '@positivegroup/nodifi-component-library/src/services/logo';

export function isLogo(name: string): name is Logo {
  return LogoList.includes(name as Logo);
}

export function isIcon(name: string): name is Icon {
  return IconList.includes(name as Icon);
}
