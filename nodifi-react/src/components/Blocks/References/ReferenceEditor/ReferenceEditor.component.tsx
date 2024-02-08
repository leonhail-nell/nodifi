import { FieldWrapper, LayoutGrid, LayoutGridItem, ReferenceEditorProps } from '@/components';
import { RelationshipOptions } from '@/constants';
import { NodifiEnumValuesRelationship } from '@/types/enums';
import { Autocomplete, Box, Stack, TextField, Typography } from '@mui/material';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { ReferenceEditorSchemaType } from './ReferenceEditor.schema';

export type ReferenceEditor = {
  referenceEditor: ReferenceEditorSchemaType;
};

export const ReferenceEditor = ({ referenceBaseType }: ReferenceEditorProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<{ referenceEditor: ReferenceEditorSchemaType }>();

  const relationship = watch('referenceEditor.relationship');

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
          error={!!errors.referenceEditor?.relationship}
          errorMessage={errors.referenceEditor?.relationship?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="referenceEditor.relationship"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete<{ label: string; value: string }>
                  id="relationship"
                  onChange={(_, data) => {
                    setValue('referenceEditor.businessName', '');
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
            error={!!errors.referenceEditor?.businessName}
            errorMessage={errors.referenceEditor?.businessName?.message}
            renderField={(error) => (
              <TextField error={error} id={'businessName'} {...register('referenceEditor.businessName')} />
            )}
          />
        ) : (
          <Box />
        )}

        <FieldWrapper
          fieldId="contactName"
          label="Contact Name"
          error={!!errors.referenceEditor?.contactName}
          errorMessage={errors.referenceEditor?.contactName?.message}
          renderField={(error) => (
            <TextField id={'contactName'} error={error} {...register('referenceEditor.contactName')} />
          )}
        />

        <FieldWrapper
          fieldId="contactNumber"
          label="Phone Number"
          error={!!errors.referenceEditor?.contactPhone}
          errorMessage={errors.referenceEditor?.contactPhone?.message}
          renderField={(error) => (
            <TextField id={'contactNumber'} error={error} {...register('referenceEditor.contactPhone')} />
          )}
        />

        <LayoutGridItem sm={12}>
          <FieldWrapper
            fieldId="email"
            label="Email"
            error={!!errors.referenceEditor?.email}
            errorMessage={errors.referenceEditor?.email?.message}
            renderField={(error) => <TextField error={error} id={'email'} {...register('referenceEditor.email')} />}
          />
        </LayoutGridItem>
      </LayoutGrid>

      <Stack spacing={1}>
        <Typography variant="h4">Address</Typography>

        <LayoutGrid breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId="address"
            label="Address"
            error={!!errors.referenceEditor?.address}
            errorMessage={errors.referenceEditor?.address?.message}
            renderField={(error) => <TextField error={error} id={'address'} {...register('referenceEditor.address')} />}
          />
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
