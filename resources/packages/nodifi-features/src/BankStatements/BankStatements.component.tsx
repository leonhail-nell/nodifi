import { BankStatements as BankStatementsPage, getColorSwatches, ThemeProvider } from '@nodifi/ui';

interface BankStatementsProps {
  brandColour: string;
  brandLogo: string;
  brokerName: string;
  brokerEmail: string;
  brokerPhone: string;
  groupName: string;
  groupEmail: string;
  groupPhone: string;
  groupAddress: string;
  isInvalid: boolean;
}

export const BankStatements = ({
  brandColour,
  brandLogo,
  brokerName,
  brokerEmail,
  brokerPhone,
  groupName,
  groupEmail,
  groupPhone,
  groupAddress,
  isInvalid,
}: BankStatementsProps) => {
  return (
    <ThemeProvider
      paletteOverride={{
        primary: getColorSwatches(brandColour),
        secondary: getColorSwatches(brandColour),
        tertiary: getColorSwatches(brandColour),
      }}
    >
      <BankStatementsPage
        brandLogo={brandLogo}
        brokerName={brokerName}
        brokerEmail={brokerEmail}
        brokerPhone={brokerPhone}
        groupName={groupName}
        groupEmail={groupEmail}
        groupPhone={groupPhone}
        groupAddress={groupAddress}
        isInvalid={isInvalid}
      />
    </ThemeProvider>
  );
};
