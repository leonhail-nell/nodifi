import { patternFormatter } from 'react-number-format';

export const AustraliaPhonePatterns = {
  mobileDefault: '#### ### ###', // 04XX XXX XXX
  landlineDefault: '## #### ####', // 0X XXXX XXXX
  businessDefault: '#### ### ###', // 1300 XXX XXX
  marketingDefault: '## ## ##', // 13 XX XX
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

  if (strippedValue.startsWith('1300') || strippedValue.startsWith('1800')) {
    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.businessDefault }).trim();
  }

  if (strippedValue.startsWith('13')) {
    return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.marketingDefault }).trim();
  }

  return patternFormatter(strippedValue, { format: AustraliaPhonePatterns.landlineDefault }).trim();
};
