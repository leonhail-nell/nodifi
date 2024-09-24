import { patternFormatter } from 'react-number-format';

export const AustraliaPhonePatterns = {
  mobileDefault: '#### ### ###', // 04XX XXX XXX
  landlineDefault: '## #### ####', // 0X XXXX XXXX
  mobileCountryCode: '+##### ### ###', // +614XX XXX XXX
  landlineCountryCode: '+### #### ####', // +61X XXXX XXXX
  noFormatting: '###############', // +614XXXXXXXX
};

export const formatPhoneWithPattern = (value?: string | null) => {
  const strippedValue = value?.replaceAll(' ', '').replaceAll('+', '');

  if (!strippedValue) return '';

  if (strippedValue.startsWith('04')) {
    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.mobileDefault }).trim();
  }

  if (strippedValue.startsWith('6') && !strippedValue.startsWith('614')) {
    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.landlineCountryCode }).trim();
  }

  if (strippedValue.startsWith('6') || strippedValue.startsWith('614')) {
    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.mobileCountryCode }).trim();
  }

  return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.landlineDefault }).trim();
};
