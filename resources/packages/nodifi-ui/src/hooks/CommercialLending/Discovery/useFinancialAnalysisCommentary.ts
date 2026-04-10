import { useCompletion } from '@ai-sdk/react';
import { getCsrfToken } from '@nodifi/insights';
import { AiEnumsFinancialAnalysisSection, TypeOfAiEnumsFinancialAnalysisSection } from '@nodifi/types';
import { marked } from 'marked';
import { useCallback, useMemo, useState } from 'react';
import { Control, UseFormSetValue, useWatch } from 'react-hook-form';
import { useNotifications } from '../../../providers';
import { EditFinancialAnalysisSchemaType } from '../../../schemas';
import { useFeatureAccess } from '../../useFeatureAccess';
import { useValidatedParams } from '../../useValidatedParams';
import { useFinancialAnalysis } from './useFinancialAnalysis';

const sectionCommentsFieldMap = {
  [AiEnumsFinancialAnalysisSection.Profitability]: 'profitabilityComments',
  [AiEnumsFinancialAnalysisSection.CashFlow]: 'cashFlowComments',
  [AiEnumsFinancialAnalysisSection.FundingAndServicing]: 'fundingAndServicingComments',
  [AiEnumsFinancialAnalysisSection.BusinessValue]: 'businessValue',
} as const satisfies Record<TypeOfAiEnumsFinancialAnalysisSection, keyof EditFinancialAnalysisSchemaType>;

const sectionCanGenerateFieldMap = {
  [AiEnumsFinancialAnalysisSection.Profitability]: 'profitabilityCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.CashFlow]: 'cashFlowCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.FundingAndServicing]: 'fundingAndServicingCanGenerateCommentary',
  [AiEnumsFinancialAnalysisSection.BusinessValue]: 'businessValueCanGenerateCommentary',
} as const;

export const useFinancialAnalysisCommentary = ({
  section,
  control,
  calculator,
  setValue,
}: {
  section: TypeOfAiEnumsFinancialAnalysisSection;
  control: Control<EditFinancialAnalysisSchemaType>;
  calculator?: string;
  setValue: UseFormSetValue<EditFinancialAnalysisSchemaType>;
}) => {
  const { isAccessible } = useFeatureAccess();
  const { application } = useValidatedParams(['application']);
  const { addNotification } = useNotifications();
  const financialAnalysis = useFinancialAnalysis(application, calculator);
  const [hasGeneratedCommentary, setHasGeneratedCommentary] = useState(false);

  const commentsField = sectionCommentsFieldMap[section];
  const canGenerateField = sectionCanGenerateFieldMap[section];
  const canGenerateCommentary = financialAnalysis.data?.[canGenerateField] ?? false;

  const {
    completion,
    complete: sendRequest,
    isLoading: isStreaming,
    setCompletion,
  } = useCompletion({
    api: `/api/v2/applications/${application}/forms/discovery/financial-scorecard/${calculator}/financial-analysis/${section}/generate-commentary`,
    headers: {
      'X-XSRF-TOKEN': getCsrfToken(),
    },
    credentials: 'include',
    onFinish: (_prompt, completionText) => {
      const html = marked.parse(completionText, { async: false });
      setValue(commentsField, html);
      setHasGeneratedCommentary(true);
    },
    onError: () => {
      addNotification({
        title: 'Failed to generate commentary',
        severity: 'error',
      });
    },
  });

  const currentComments = useWatch({ control, name: commentsField });
  const originalComments = useMemo(
    () => financialAnalysis.data?.[commentsField] ?? '',
    [commentsField, financialAnalysis.data]
  );

  const isAwaitingStream = isStreaming && !completion;

  const showUndo = useMemo(
    () => currentComments !== originalComments && hasGeneratedCommentary,
    [originalComments, hasGeneratedCommentary, currentComments]
  );

  const handleUndo = useCallback(() => {
    setValue(commentsField, originalComments ?? '');
    setHasGeneratedCommentary(false);
  }, [commentsField, originalComments, setValue]);

  const handleGenerate = useCallback(() => {
    setHasGeneratedCommentary(false);
    setCompletion('');
    setValue(commentsField, '');
    void sendRequest('');
  }, [commentsField, sendRequest, setCompletion, setValue]);

  return {
    completion,
    financialAnalysis,
    featureIsEnabled: isAccessible('financialAnalysisCommentary'),
    canGenerateCommentary,
    isGenerating: isStreaming,
    isAwaitingStream,
    showUndo,
    handleUndo,
    handleGenerate,
  };
};
