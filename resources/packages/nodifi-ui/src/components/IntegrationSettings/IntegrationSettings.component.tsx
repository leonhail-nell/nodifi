import {
  CalculatorTableContainer,
  IntegrationSettingsDescription,
  IntegrationSettingsProps,
  IntgerationSettingsForm,
} from '@/components';
import { IntegrationSettingsApplicationType, LenderLogosFromSlug, OtherLenderConnectorsLogo } from '@/constants';
import { TypeOfIntegrationSettingsApplicationType } from '@/types';
import { Check, Close, ErrorOutline } from '@mui/icons-material';
import {
  Alert,
  AlertTitle,
  Box,
  Chip,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { isEmpty } from 'lodash';
import { memo, useCallback } from 'react';

const IntegrationSettingsApplicantionTypeIcon = memo(
  ({
    connectorType,
    type,
  }: {
    connectorType: App.Data.Integrations.ConnectorType;
    type: TypeOfIntegrationSettingsApplicationType;
  }) => {
    const checkApplicationType = useCallback(
      (type: TypeOfIntegrationSettingsApplicationType) => connectorType.features.indexOf(type) !== -1,
      [connectorType]
    );

    return checkApplicationType(type) ? (
      <Check fontSize={'small'} color={'success'} />
    ) : (
      <Close fontSize={'small'} color={'error'} />
    );
  }
);

export const IntegrationSettings = ({
  connectorType,
  isLender = true,
  enabled,
  errorMessage,
}: IntegrationSettingsProps) => {
  return (
    <Stack spacing={3}>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Box
          component={'img'}
          maxWidth={256}
          maxHeight={32}
          src={
            isLender && connectorType.lenderSlug
              ? LenderLogosFromSlug[connectorType.lenderSlug]
              : OtherLenderConnectorsLogo[connectorType.slug]
          }
        />
        <Chip
          size="small"
          sx={(theme) => ({
            backgroundColor: enabled ? theme.palette.success.lighter : theme.palette.error.lighter,
            color: enabled ? theme.palette.success.main : theme.palette.error.main,
          })}
          label={enabled ? 'Enabled' : 'Disabled'}
        />
      </Stack>
      {!isEmpty(connectorType.lenderSlug) && (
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
                    <IntegrationSettingsApplicantionTypeIcon
                      connectorType={connectorType}
                      type={IntegrationSettingsApplicationType.ConsumerSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicantionTypeIcon
                      connectorType={connectorType}
                      type={IntegrationSettingsApplicationType.ConsumerUnsecured}
                    />
                  </TableCell>
                </TableRow>
                <TableRow>
                  <TableCell>Commercial</TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicantionTypeIcon
                      connectorType={connectorType}
                      type={IntegrationSettingsApplicationType.CommercialSecured}
                    />
                  </TableCell>
                  <TableCell>
                    <IntegrationSettingsApplicantionTypeIcon
                      connectorType={connectorType}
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
        <IntgerationSettingsForm fieldNames={connectorType.fields} />
      </Stack>
      {errorMessage && (
        <Alert severity={'error'} icon={<ErrorOutline fontSize={'small'} />} sx={{ width: '100%' }}>
          <AlertTitle>{errorMessage}</AlertTitle>
        </Alert>
      )}
      <Stack spacing={1}>
        <Typography variant={'h6'}>How to obtain credentials</Typography>
        <IntegrationSettingsDescription connector={connectorType.slug} />
      </Stack>
    </Stack>
  );
};
