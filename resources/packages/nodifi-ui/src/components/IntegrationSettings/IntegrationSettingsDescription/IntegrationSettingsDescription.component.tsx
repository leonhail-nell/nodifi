import { EnumsConnectorTypeSlug } from '@/types/enums';
import { ReactElement } from 'react';
import {
  CapitalSettingsDescription,
  FinanceOneSettingsDescription,
  MacquarieSettingsDescription,
  Money3SettingsDescription,
  MoneyPlaceSettingsDescription,
  MorrisSettingsDescription,
  NowFinanceSettingsDescription,
  PepperSettingsDescription,
  PlentiSettingsDescription,
  SimpleKycSettingsDescription,
  SocietyOneSettingsDescription,
  WestpacSettingsDescription,
  WisrSettingsDescription,
} from './LenderSettingsDescription';

export const IntegrationSettingsDescription = ({ connectorTypeSlug }: { connectorTypeSlug: string }) => {
  const InformationForms = new Map<string, ReactElement>([
    [EnumsConnectorTypeSlug.SocietyOne, <SocietyOneSettingsDescription />],
    [EnumsConnectorTypeSlug.Morris, <MorrisSettingsDescription />],
    [EnumsConnectorTypeSlug.FinanceOne, <FinanceOneSettingsDescription />],
    [EnumsConnectorTypeSlug.Capital, <CapitalSettingsDescription />],
    [EnumsConnectorTypeSlug.Macquarie, <MacquarieSettingsDescription />],
    [EnumsConnectorTypeSlug.Money3, <Money3SettingsDescription />],
    [EnumsConnectorTypeSlug.MoneyPlace, <MoneyPlaceSettingsDescription />],
    [EnumsConnectorTypeSlug.NowFinance, <NowFinanceSettingsDescription />],
    [EnumsConnectorTypeSlug.Pepper, <PepperSettingsDescription />],
    [EnumsConnectorTypeSlug.PlentiSecured, <PlentiSettingsDescription isSecured />],
    [EnumsConnectorTypeSlug.PlentiUnsecured, <PlentiSettingsDescription />],
    [EnumsConnectorTypeSlug.SimpleKyc, <SimpleKycSettingsDescription />],
    [EnumsConnectorTypeSlug.Westpac, <WestpacSettingsDescription />],
    [EnumsConnectorTypeSlug.Wisr, <WisrSettingsDescription />],
  ]);

  return InformationForms.get(connectorTypeSlug) || null;
};
