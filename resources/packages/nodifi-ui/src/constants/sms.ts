import { SMSEnumsSmsStatus } from '@nodifi/types';

export const SmsStatusText = {
  [SMSEnumsSmsStatus.Sending]: 'Sending',
  [SMSEnumsSmsStatus.Sent]: 'Sent',
  [SMSEnumsSmsStatus.FailedToSend]: 'Failed To Send',
  [SMSEnumsSmsStatus.WrongNumber]: 'Wrong Number',
  [SMSEnumsSmsStatus.Delivered]: 'Delivered',
  [SMSEnumsSmsStatus.NoCredits]: 'No Credits Available',
};

export const SMS_MAGIC_MAX_CHARACTERS_PER_SMS = 160;

export const SMS_MAGIC_MAX_CHARACTER_COUNT = 700;

export const AustralianMobilePatterns = {
  default: '#### ### ###', // 04XX XXX XXX
  withCountryCode: '### ### ### ###', // +614 XXX XXX XXX
  withCountryCodeNoPlus: '##### ### ###', // 614XX XXX XXX
  noFormatting: '###############', // +614XXXXXXXXX
};
