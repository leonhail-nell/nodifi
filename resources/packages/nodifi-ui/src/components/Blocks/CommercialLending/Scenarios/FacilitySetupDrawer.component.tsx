import { zodResolver } from '@hookform/resolvers/zod';
import { FormControlLabel, Radio, RadioGroup, Stack } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsCommercialLendingFacilityType, TypeOfEnumsCommercialLendingFacilityType } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { BaseDrawerSizes, Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { FacilitySetupSchemaType, facilitySetupSchema } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

interface FacilitySetupDrawerProps {
  facilityType?: TypeOfEnumsCommercialLendingFacilityType;
  onSave?: (type: TypeOfEnumsCommercialLendingFacilityType) => void;
}

export const FacilitySetupDrawer = ({
  onSave,
  facilityType = EnumsCommercialLendingFacilityType.New,
}: FacilitySetupDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.FacilitySetupDrawer);

  const methods = useForm<FacilitySetupSchemaType>({
    defaultValues: {
      facilityType: EnumsCommercialLendingFacilityType.New,
    },
    values: {
      facilityType,
    },
    mode: 'onBlur',
    resolver: zodResolver(facilitySetupSchema),
  });

  const { control, handleSubmit, reset } = methods;

  const handleCloseDrawer = useCallback(() => {
    reset();
    close();
  }, [reset, close]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        onSave?.(data.facilityType);
        handleCloseDrawer();
      },
      (errors) => console.error('Form Errors:', errors)
    )();
  }, [onSave, handleSubmit, handleCloseDrawer]);

  return (
    <BaseDrawer
      data-testid="facility-setup-drawer"
      open={isOpen}
      title={'Setup'}
      onClose={handleCloseDrawer}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleCloseDrawer,
        buttonProps: {
          variant: 'light',
        },
      }}
      size={BaseDrawerSizes.lg}
    >
      <Stack>
        <FieldWrapper
          fieldId={'facilityType'}
          label={'Facility Options'}
          fullWidth
          disableHelperText
          renderField={() => (
            <Controller
              name={`facilityType`}
              control={control}
              render={({ field }) => (
                <RadioGroup {...field}>
                  {Object.values(EnumsCommercialLendingFacilityType).map((type) => (
                    <FormControlLabel
                      value={type}
                      control={<Radio />}
                      label={t(type, { ns: 'commercialScenarioFacilityTypes' })}
                      key={type}
                    />
                  ))}
                </RadioGroup>
              )}
            />
          )}
        />
      </Stack>
    </BaseDrawer>
  );
};
