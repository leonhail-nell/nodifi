import { EnumsConnectorTypeSlug } from '@nodifi/types';
import { ReactElement } from 'react';
import { CapitalSettingsDescription } from './LenderSettingsDescription/CapitalSettingsDescription.component';
import { FinanceOneSettingsDescription } from './LenderSettingsDescription/FinanceOneSettingsDescription.component';
import { MacquarieSettingsDescription } from './LenderSettingsDescription/MacquarieSettingsDescription.component';
import { Money3SettingsDescription } from './LenderSettingsDescription/Money3SettingsDescription.component';
import { MoneyPlaceSettingsDescription } from './LenderSettingsDescription/MoneyPlaceSettingsDescription.component';
import { MorrisSettingsDescription } from './LenderSettingsDescription/MorrisSettingsDescription.component';
import { NowFinanceSettingsDescription } from './LenderSettingsDescription/NowFinanceSettingsDescription.component';
import { PepperSettingsDescription } from './LenderSettingsDescription/PepperSettingsDescription.component';
import { PlentiSettingsDescription } from './LenderSettingsDescription/PlentiSettingsDescription.component';
import { SimpleKycSettingsDescription } from './LenderSettingsDescription/SimpleKycSettingsDescription.component';
import { SocietyOneSettingsDescription } from './LenderSettingsDescription/SocietyOneSettingsDescription.component';
import { WestpacSettingsDescription } from './LenderSettingsDescription/WestpacSettingsDescription.component';
import { WisrSettingsDescription } from './LenderSettingsDescription/WisrSettingsDescription.component';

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
