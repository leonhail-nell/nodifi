import Add from '@mui/icons-material/Add';
import { Button, Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';
import { memo, useCallback, useMemo, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';
import { itemExists } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AssetDetails } from './AssetDetails.component';
import { LiabilityDetails } from './LiabilityDetails.component';
import { UnmappedLiabilitiesTable } from './UnmappedLiabilitiesTable.component';

const CustomerLiabilityForm = memo(
  ({
    toggleValue,
    handleAddOtherAssetLoan,
    handleRemoveLoan,
    onClickRemoveLiability,
    onClickAddLiability,
    liability,
  }: {
    toggleValue: boolean;
    handleAddOtherAssetLoan: () => void;
    handleRemoveLoan: () => void;
    onClickRemoveLiability?: () => void;
    onClickAddLiability?: (liabilityKind?: string) => void;
    liability?: string;
  }) => (
    <Stack flex={1}>
      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 6 }}>
        <FieldWrapper
          label={'Do you have a loan on this asset?'}
          fieldId={'hasLoan'}
          renderField={() => (
            <ToggleButtonGroup fullWidth exclusive size={'medium'} value={toggleValue}>
              <ToggleButton value={true} onChange={handleAddOtherAssetLoan}>
                Yes
              </ToggleButton>
              <ToggleButton value={false} onChange={handleRemoveLoan}>
                No
              </ToggleButton>
            </ToggleButtonGroup>
          )}
        />
      </LayoutGrid>

      {toggleValue && (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liability ? (
            <LiabilityDetails
              liability={liability}
              onRemoveLiability={() => onClickRemoveLiability?.()}
              showRemove={false}
              hideToBePaidOut
            />
          ) : (
            <LayoutGrid spacing={1} breakPoints={{ xs: 12, md: 6 }}>
              <Stack spacing={1}>
                <Typography color={'textSecondary'}>What type of loan is against this asset?</Typography>

                <Stack direction={'row'} spacing={2}>
                  <Button
                    key={NodifiEnumKindsLiability.CarLoan}
                    variant={'light'}
                    startIcon={<Add />}
                    onClick={() => onClickAddLiability?.(NodifiEnumKindsLiability.CarLoan)}
                  >
                    Car Loan
                  </Button>
                  <Button
                    key={NodifiEnumKindsLiability.NovatedLease}
                    variant={'light'}
                    startIcon={<Add />}
                    onClick={() => onClickAddLiability?.(NodifiEnumKindsLiability.NovatedLease)}
                  >
                    Novated Lease
                  </Button>
                </Stack>
              </Stack>
            </LayoutGrid>
          )}
        </Stack>
      )}
    </Stack>
  )
);

export type AssetAndLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  onClickAddLiability?: (liabilityKind?: string) => void;
  onClickMergeLiability?: (
    liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData
  ) => void;
  onClickRemoveLiability?: () => void;
  liability?: string;
  isCustomerPortal: boolean;
  unmappedLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
};

export const AssetAndLiabilityForm = ({
  kind,
  applicants,
  onClickAddLiability,
  onClickMergeLiability,
  onClickRemoveLiability,
  liability,
  isCustomerPortal,
  unmappedLiabilities = [],
}: AssetAndLiabilityFormProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>();
  const [toggleValue, setToggleValue] = useState<boolean>(Boolean(liability));

  const showAssignTo = useMemo(() => applicants && applicants.length > 1, [applicants]);
  const isMotorVehicle = useMemo(
    () =>
      itemExists(
        [NodifiEnumKindsAsset.MotorVehicle, NodifiEnumKindsLiability.NovatedLease, NodifiEnumKindsLiability.CarLoan],
        kind
      ),
    [kind]
  );

  const handleAddOtherAssetLoan = useCallback(() => {
    if (!isMotorVehicle) {
      onClickAddLiability?.(NodifiEnumKindsLiability.OtherAssetLoan);
    }

    setToggleValue(true);
  }, [isMotorVehicle, onClickAddLiability]);

  const handleRemoveLoan = useCallback(() => {
    setToggleValue(false);
    onClickRemoveLiability?.();
  }, [onClickRemoveLiability]);

  const addLiabilityButtons = useMemo(
    () =>
      kind === NodifiEnumKindsAsset.MotorVehicle ||
      kind === NodifiEnumKindsLiability.NovatedLease ||
      kind === NodifiEnumKindsLiability.CarLoan
        ? [
            {
              value: NodifiEnumKindsLiability.CarLoan,
              label: 'Car Loan',
            },
            {
              value: NodifiEnumKindsLiability.NovatedLease,
              label: 'Novated Lease',
            },
          ]
        : [
            {
              value: NodifiEnumKindsLiability.OtherAssetLoan,
              label: 'Liability',
            },
          ],
    [kind]
  );

  return (
    <Stack flex={1} spacing={2}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            label={'Assign to'}
            fieldId={'assignedTo'}
            error={!!errors.assignedTo}
            errorMessage={errors.assignedTo?.message}
            renderField={() => (
              <CheckButtonField control={control} name={'assignedTo'}>
                {applicants.map((applicant) => (
                  <CheckButton
                    fullWidth
                    key={applicant.entity.id}
                    title={applicant.entity.name}
                    subtitle={applicant.kind.name}
                    value={applicant.entity.id}
                  />
                ))}
              </CheckButtonField>
            )}
          />
        </LayoutGrid>
      )}

      <AssetDetails kind={kind} />

      {isCustomerPortal ? (
        <CustomerLiabilityForm
          toggleValue={toggleValue}
          handleAddOtherAssetLoan={handleAddOtherAssetLoan}
          handleRemoveLoan={handleRemoveLoan}
          onClickRemoveLiability={onClickRemoveLiability}
          onClickAddLiability={onClickAddLiability}
          liability={liability}
        />
      ) : (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liability ? (
            <LiabilityDetails liability={liability} onRemoveLiability={() => onClickRemoveLiability?.()} />
          ) : (
            <Stack spacing={1}>
              <Typography color={'text.secondary'}>No linked liability.</Typography>

              <Stack direction={'row'} spacing={2}>
                {addLiabilityButtons.map((l) => (
                  <Button
                    key={l.value}
                    variant="light"
                    startIcon={<Add />}
                    onClick={() => onClickAddLiability?.(l.value)}
                  >
                    {l.label}
                  </Button>
                ))}
              </Stack>

              {unmappedLiabilities.length > 0 && (
                <UnmappedLiabilitiesTable liabilities={unmappedLiabilities} onClick={onClickMergeLiability} />
              )}
            </Stack>
          )}
        </Stack>
      )}
    </Stack>
  );
};
