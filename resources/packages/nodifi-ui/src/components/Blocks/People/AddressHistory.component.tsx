import Add from '@mui/icons-material/Add';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { NodifiInsights } from '@nodifi/insights';
import { InsightsEnumsInsightType, NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { format } from 'date-fns';
import { forwardRef, MutableRefObject, useCallback, useMemo } from 'react';
import { useParams } from 'react-router';
import { DateFormat } from '../../../constants';
import { useFeatureAccess } from '../../../hooks';
import { InsightsThemeProvider } from '../../../themes';
import { ActionsMenu } from '../../common/ActionsMenu.component';
import { SplitButton } from '../../common/SplitButton.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { AddressFormMethods } from './EditAddressDrawer.component';

export interface AddressHistoryProps {
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[];
  onAddAddress?: () => void;
  onCopyExistingAddress?: () => void;
  onCopyApplicantAddressHistory?: () => void;
  onDelete?: (occupancy?: string) => void;
  onEdit?: (id: string | null) => void;
}

export const AddressHistory = forwardRef<AddressFormMethods, AddressHistoryProps>(
  ({ addresses, onAddAddress, onCopyExistingAddress, onCopyApplicantAddressHistory, onEdit, onDelete }, ref) => {
    const { application, person } = useParams();
    const { isAccessible } = useFeatureAccess();
    const formRef = ref as MutableRefObject<AddressFormMethods | null>;

    const getDateText = useCallback((to?: string | null, from?: string | null, isCurrent: boolean = false) => {
      const formattedFrom = from ? format(from, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';
      const formattedTo = to ? format(to, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';

      if (isCurrent) {
        return from ? `${formattedFrom} - Current` : 'Current';
      }

      return `${formattedFrom} - ${formattedTo}`;
    }, []);

    const referenceActions = useCallback(
      (row: App.ApplicationForms.People.Data.Responses.OccupancyData) => [
        {
          icon: Edit,
          title: 'Edit',
          onClick: () => onEdit?.(row.id),
        },
        {
          icon: Delete,
          title: 'Delete',
          onClick: () => onDelete?.(row.id ?? undefined),
        },
      ],
      [onEdit, onDelete]
    );

    const addressSubActions = useMemo(
      () => [
        {
          title: 'Copy Existing Address',
          onClick: onCopyExistingAddress,
        },
        {
          title: 'Copy Person Address History',
          onClick: onCopyApplicantAddressHistory,
          disabled: !addresses || addresses.length > 0,
        },
      ],
      [onCopyExistingAddress, onCopyApplicantAddressHistory, addresses]
    );

    return (
      <Stack spacing={2} mb={4}>
        <Stack direction={'row'} justifyContent={'space-between'}>
          <Stack spacing={0.5}>
            <Typography variant="h3">Address History</Typography>

            <Typography>
              Please provide 3 years of history for the individuals primary place of residence along with their current
              postal address.
            </Typography>
          </Stack>

          <SplitButton
            buttonText="Address"
            buttonProps={{
              startIcon: <Add />,
              onClick: () => onAddAddress?.(),
            }}
            actions={addressSubActions}
            sx={{ alignSelf: 'start' }}
          />
        </Stack>

        {isAccessible('applicationInsights') && (
          <InsightsThemeProvider>
            <NodifiInsights
              tooltip={'Address insights from Equifax Data'}
              application={application}
              filter={(insight) => insight?.forId === person}
              config={[
                {
                  type: InsightsEnumsInsightType.Address,
                  label: 'Address',
                  onAccept: () => {
                    formRef.current?.setShowManualAddress(true);
                    onAddAddress?.();
                  },
                  items: [
                    {
                      label: 'Street Number',
                      fieldId: 'streetNumber',
                      onAccept: (value) =>
                        formRef.current?.setValue('address.streetNumber', value, { shouldDirty: true }),
                    },
                    {
                      label: 'Street Name',
                      fieldId: 'streetName',
                      onAccept: (value) =>
                        formRef.current?.setValue('address.streetName', value, { shouldDirty: true }),
                    },
                    {
                      label: 'Street Type',
                      fieldId: 'streetType',
                      onAccept: (value) =>
                        formRef.current?.setValue('address.streetType', value, { shouldDirty: true }),
                    },
                    {
                      label: 'Suburb',
                      fieldId: 'suburb',
                      onAccept: (value) => formRef.current?.setValue('address.suburb', value, { shouldDirty: true }),
                    },
                    {
                      label: 'Postcode',
                      fieldId: 'postcode',
                      onAccept: (value) => formRef.current?.setValue('address.postcode', value, { shouldDirty: true }),
                    },
                    {
                      label: 'State',
                      fieldId: 'state',
                      onAccept: (value) => formRef.current?.setValue('address.state', value, { shouldDirty: true }),
                    },
                    {
                      label: 'First Reported',
                      fieldId: 'firstReportedAt',
                      onAccept: (value) =>
                        formRef.current?.setValue('startDate', new Date(value), { shouldDirty: true }),
                    },
                    {
                      label: 'Last Reported',
                      fieldId: 'lastReportedAt',
                      onAccept: (value) => formRef.current?.setValue('endDate', new Date(value), { shouldDirty: true }),
                    },
                  ],
                },
              ]}
            />
          </InsightsThemeProvider>
        )}

        <TableContainer>
          <Table id="addressHistoryTable" data-testid={'address-history-table'}>
            <TableHead>
              <TableRow>
                <TableCell>Type</TableCell>
                <TableCell>Address</TableCell>
                <TableCell>Dates</TableCell>
                <TableCell></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              {addresses && addresses.length > 0 ? (
                addresses?.map((row) => (
                  <StyledTableRow onClick={() => onEdit?.(row.id)} key={row.id}>
                    <TableCell>{row.type}</TableCell>
                    <TableCell>{row.address?.fullAddress}</TableCell>
                    <TableCell>
                      {getDateText(row.endDate, row.startDate, row.type === NodifiEnumValuesOccupancySituation.Current)}
                    </TableCell>
                    <TableCell size={'small'} width={60}>
                      <ActionsMenu actions={referenceActions(row)} />
                    </TableCell>
                  </StyledTableRow>
                ))
              ) : (
                <StyledTableRow noCursor noHover>
                  <TableCell colSpan={6}>No address history found.</TableCell>
                </StyledTableRow>
              )}
            </TableBody>
          </Table>
        </TableContainer>
      </Stack>
    );
  }
);

AddressHistory.displayName = 'AddressHistory';
