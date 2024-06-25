import {
  AccordionSelectorItem,
  AssetsAndLiabilitiesTypeSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AssetsAndLiabilitiesSchemaType, assetsAndLiabilitiesSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export const EditAssetsAndLiabilities = () => {
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<string>>();

  const methods = useForm<AssetsAndLiabilitiesSchemaType>({
    defaultValues: {
      category: '',
      parentKind: '',
      kind: '',
    },
    mode: 'onBlur',
    resolver: zodResolver(assetsAndLiabilitiesSchema),
  });

  const { setValue, watch } = methods;

  const [category, parentKind, kind] = watch(['category', 'parentKind', 'kind']);

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<string>) => {
      if (!item.value) return;

      setShowSelector(!!item.children);
      setCurrentValue(item);

      if (category === '') {
        return setValue('category', item.value);
      }

      if (parentKind === '') {
        return setValue('parentKind', item.value);
      }

      if (kind === '') {
        return setValue('kind', item.value);
      }
    },
    [category, parentKind, kind, setValue]
  );

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={'../'} label="Assets & Liabilities" />

        <PageTitle title={'Add Asset or Liability edit'} />
      </PageHeader>

      <PageContent>
        {showSelector ? (
          <AssetsAndLiabilitiesTypeSelector
            onSelected={handleTypeSelected}
            noChildren={category === '' || !currentValue?.children?.find((child) => child?.children)}
          />
        ) : (
          <FormProvider {...methods}>
            <Typography>The Form should show</Typography>
          </FormProvider>
        )}
      </PageContent>
    </PageContainer>
  );
};
