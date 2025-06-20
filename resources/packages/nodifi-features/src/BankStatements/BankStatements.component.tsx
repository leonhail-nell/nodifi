import { Stack, Typography } from '@mui/material';
import {
  BankStatements as BankStatementsPage,
  ClientExperienceBrandedMessage,
  ClientExperienceHeroLayout,
  ClientExperiencePageLayout,
  getColorSwatches,
  ThemeProvider,
} from '@nodifi/ui';

interface BankStatementsProps {
  multibankIframeUrl: string;
  centrelinkIframeUrl: string;
  individuals: string[];
  businesses: string[];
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
  multibankIframeUrl,
  centrelinkIframeUrl,
  individuals,
  businesses,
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
      {isInvalid && (
        <ClientExperienceHeroLayout>
          <ClientExperienceBrandedMessage logo={brandLogo} title="Bank Statement Request Not Found">
            <Typography>The link you are trying to access is no longer available or is invalid.</Typography>
            <Typography>Please contact your broker for assistance.</Typography>
          </ClientExperienceBrandedMessage>
        </ClientExperienceHeroLayout>
      )}

      {!isInvalid && (
        <ClientExperiencePageLayout
          brandLogo={brandLogo}
          sidebarContent={
            <Stack spacing={3}>
              <Stack spacing={0.5}>
                <Typography variant="body2">{brokerName}</Typography>
                <Typography>{brokerEmail}</Typography>
                <Typography>{brokerPhone}</Typography>
              </Stack>
              <Stack spacing={0.5}>
                <Typography variant="body2">{groupName}</Typography>
                <Typography>{groupEmail}</Typography>
                <Typography>{groupPhone}</Typography>
                <Typography>{groupAddress}</Typography>
              </Stack>
            </Stack>
          }
        >
          <BankStatementsPage
            multibankIframeUrl={multibankIframeUrl}
            centrelinkIframeUrl={centrelinkIframeUrl}
            individuals={individuals}
            businesses={businesses}
          />
        </ClientExperiencePageLayout>
      )}
    </ThemeProvider>
  );
};
