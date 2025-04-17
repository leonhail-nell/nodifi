import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsAsset, NodifiEnumKindsLiability } from '@nodifi/types';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { AssetDetails } from './AssetDetails.component';
import { LiabilityDetails } from './LiabilityDetails.component';
import { UnmappedLiabilitiesTable } from './UnmappedLiabilitiesTable.component';

export type AssetAndLiabilityFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  onClickAddLiability?: (liabilityKind?: string) => void;
  onClickMergeLiability?: (
    liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData
  ) => void;
  onClickRemoveLiability?: () => void;
  liability?: string;
  unmappedLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
};

export const AssetAndLiabilityForm = ({
  kind,
  applicants,
  onClickAddLiability,
  onClickMergeLiability,
  onClickRemoveLiability,
  liability,
  unmappedLiabilities = [],
}: AssetAndLiabilityFormProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>();

  const showAssignTo = applicants && applicants.length > 1;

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
    <Stack flex={1}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            label="Assigned to"
            fieldId="assignedTo"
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
    </Stack>
  );
};
