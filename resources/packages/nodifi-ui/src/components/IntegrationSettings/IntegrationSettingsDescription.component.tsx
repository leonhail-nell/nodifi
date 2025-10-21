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
    [EnumsConnectorTypeSlug.SocietyOne, <SocietyOneSettingsDescription key="society-one" />],
    [EnumsConnectorTypeSlug.Morris, <MorrisSettingsDescription key="morris" />],
    [EnumsConnectorTypeSlug.FinanceOne, <FinanceOneSettingsDescription key="finance-one" />],
    [EnumsConnectorTypeSlug.Capital, <CapitalSettingsDescription key="capital" />],
    [EnumsConnectorTypeSlug.Macquarie, <MacquarieSettingsDescription key="macquarie" />],
    [EnumsConnectorTypeSlug.Money3, <Money3SettingsDescription key="money3" />],
    [EnumsConnectorTypeSlug.MoneyPlace, <MoneyPlaceSettingsDescription key="money-place" />],
    [EnumsConnectorTypeSlug.NowFinance, <NowFinanceSettingsDescription key="now-finance" />],
    [EnumsConnectorTypeSlug.Pepper, <PepperSettingsDescription key="pepper" />],
    [EnumsConnectorTypeSlug.PlentiSecured, <PlentiSettingsDescription key="plenti-secured" isSecured />],
    [EnumsConnectorTypeSlug.PlentiUnsecured, <PlentiSettingsDescription key="plenti-unsecured" />],
    [EnumsConnectorTypeSlug.SimpleKyc, <SimpleKycSettingsDescription key="simple-kyc" />],
    [EnumsConnectorTypeSlug.Westpac, <WestpacSettingsDescription key="westpac" />],
    [EnumsConnectorTypeSlug.Wisr, <WisrSettingsDescription key="wisr" />],
  ]);

  return InformationForms.get(connectorTypeSlug) || null;
};
