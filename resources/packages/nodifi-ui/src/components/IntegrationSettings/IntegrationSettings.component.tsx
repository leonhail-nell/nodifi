import Check from '@mui/icons-material/Check';
import Close from '@mui/icons-material/Close';
import ErrorOutline from '@mui/icons-material/ErrorOutline';
import { Alert, Box, Chip, Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { IntegrationSettingsApplicationType, LenderLogosFromSlug, OtherLenderConnectorsLogo } from '../../constants';
import { IntegrationSettingSchemaType } from '../../schemas';
import { TypeOfIntegrationSettingsApplicationType } from '../../types';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';
import { IntegrationSettingsDescription } from './IntegrationSettingsDescription.component';
import { IntegrationSettingsForm } from './IntegrationSettingsForm.component';

const IntegrationSettingsApplicationTypeIcon = memo(
  ({
    integration,
    type,
  }: {
    integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData;
    type: TypeOfIntegrationSettingsApplicationType;
  }) => {
    const checkApplicationType = useCallback(
      (type: TypeOfIntegrationSettingsApplicationType) => integration.features.indexOf(type) !== -1,
      [integration]
    );

    return checkApplicationType(type) ? (
      <Check fontSize={'small'} color={'success'} />
    ) : (
      <Close fontSize={'small'} color={'error'} />
    );
  }
);

interface IntegrationSettingsProps {
  integration: App.AccountSettings.Integrations.Data.Responses.IntegrationData;
}

export const IntegrationSettings = ({ integration }: IntegrationSettingsProps) => {
  const {
    formState: { errors },
  } = useFormContext<IntegrationSettingSchemaType>();

  return (
    <Stack spacing={3}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Box
          component={'img'}
          maxWidth={256}
          height={32}
          src={
            integration.isLenderIntegration
              ? LenderLogosFromSlug[integration.lenderSlug]
              : OtherLenderConnectorsLogo[integration.slug]
          }
        />
        <Chip
          size="small"
          sx={(theme) => ({
            backgroundColor: integration.isEnabled ? theme.palette.success.lighter : theme.palette.error.lighter,
            color: integration.isEnabled ? theme.palette.success.main : theme.palette.error.main,
          })}
          label={integration.isEnabled ? 'Enabled' : 'Disabled'}
        />
      </Stack>
      {integration.isLenderIntegration && (
        <Stack spacing={1}>
          <Typography variant={'h6'}>Application Types Supported</Typography>
          <CalculatorTableContainer>
            <Table data-testid={'integration-settings'} stickyHeader aria-label="sticky table">
              <TableHead>
                <TableRow>
                  <TableCell width={120}>Type</TableCell>
                  <TableCell width={120}>Secured</TableCell>
                  <TableCell>Unsecured</TableCell>
                </TableRow>
              </TableHead>
              <TableBody>
                <TableRow>
                  <TableCell>Consumer</TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      integration={integration}
                      type={IntegrationSettingsApplicationType.ConsumerSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      integration={integration}
                      type={IntegrationSettingsApplicationType.ConsumerUnsecured}
                    />
                  </TableCell>
                </TableRow>
                <TableRow>
                  <TableCell>Commercial</TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      integration={integration}
                      type={IntegrationSettingsApplicationType.CommercialSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicationTypeIcon
                      integration={integration}
                      type={IntegrationSettingsApplicationType.CommercialUnsecured}
                    />
                  </TableCell>
                </TableRow>
              </TableBody>
            </Table>
          </CalculatorTableContainer>
        </Stack>
      )}
      <Stack spacing={1}>
        <Typography variant={'h6'}>Credentials</Typography>

        <IntegrationSettingsForm fields={integration.fields} />

        {errors.credentials?.serverError && (
          <Alert severity={'error'} icon={<ErrorOutline fontSize={'small'} />} sx={{ width: '100%' }}>
            {errors.credentials.serverError.message}
          </Alert>
        )}
      </Stack>
      <Stack spacing={1}>
        <Typography variant={'h6'}>How to obtain credentials</Typography>
        <IntegrationSettingsDescription connectorTypeSlug={integration.slug} />
      </Stack>
    </Stack>
  );
};
