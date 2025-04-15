import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { NodifiEnumValuesRelationship } from '@nodifi/types';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { RelationshipOptions } from '../../../constants';
import { ReferenceEditorSchemaType } from '../../../schemas';
import { NodifiEnumKindsReferenceType } from '../../../types';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';

export interface ReferenceEditorProps {
  referenceBaseType?: NodifiEnumKindsReferenceType;
}

export const ReferenceEditor = ({ referenceBaseType }: ReferenceEditorProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<ReferenceEditorSchemaType>();

  const relationship = watch('relationship');

  const businessNameRequired = useMemo(
    () =>
      (
        [
          NodifiEnumValuesRelationship.Accountant,
          NodifiEnumValuesRelationship.Trade,
          NodifiEnumValuesRelationship.WorkColleague,
          NodifiEnumValuesRelationship.LandlordREAgent,
        ] as string[]
      ).includes(relationship || ''),
    [relationship]
  );

  if (!referenceBaseType) {
    return <></>;
  }

  return (
    <Stack spacing={1.5}>
      <LayoutGrid spacing={2} rowSpacing={0} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId="relationship"
          label="Relationship"
          error={!!errors.relationship}
          errorMessage={errors.relationship?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="relationship"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete<{ label: string; value: string }>
                  id="relationship"
                  onChange={(_, data) => {
                    setValue('businessName', '');
                    onChange(data?.value);
                  }}
                  disabled={RelationshipOptions[referenceBaseType].length === 1}
                  value={RelationshipOptions[referenceBaseType].find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={RelationshipOptions[referenceBaseType] || []}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {businessNameRequired ? (
          <FieldWrapper
            fieldId="businessName"
            label="Business Name"
            error={!!errors.businessName}
            errorMessage={errors.businessName?.message}
            renderField={(error) => <TextField error={error} id={'businessName'} {...register('businessName')} />}
          />
        ) : (
          <Box />
        )}

        <FieldWrapper
          fieldId="contactName"
          label="Contact Name"
          error={!!errors.name}
          errorMessage={errors.name?.message}
          renderField={(error) => <TextField id={'contactName'} error={error} {...register('name')} />}
        />

        <FieldWrapper
          fieldId="contactNumber"
          label="Phone Number"
          error={!!errors.phone}
          errorMessage={errors.phone?.message}
          renderField={(error, id) => <MaskedPhoneField id={id} name={'phone'} control={control} error={error} />}
        />

        <LayoutGridItem breakPoints={{ sm: 12 }}>
          <FieldWrapper
            fieldId="email"
            label="Email"
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error) => <TextField error={error} id={'email'} {...register('email')} />}
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Stack spacing={1}>
        <Typography variant="h4">Address</Typography>

        <AddressField fieldId={'address'} breakPoints={{ xs: 12, md: 6 }} />
      </Stack>
    </Stack>
  );
};
