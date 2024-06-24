import { Paginator } from '@/types';
import { range, tap } from 'lodash';

/**
 * Defines the creation of a data object of type `T`
 */
export class Factory<T extends object> {
  private afterCreateCallbacks: Array<(obj: T) => T> = [];

  /**
   * Returns the initial state of the data object, before being modified by
   * `afterCreate` callbacks.
   */
  protected definition(): T {
    throw new Error('Factory::definition() not implemented!');
  }

  /**
   * Allows a callback to be run after the data object has been created.
   *
   * @param callback The callback to run on the data object. This is immutable,
   * so you will need to return the modified data object.
   */
  protected afterCreate(callback: (obj: T) => T) {
    this.afterCreateCallbacks.push(callback);

    return this;
  }

  /**
   * Create an instance of the data object defined in this factory.
   *
   * @param additionalProperties These properties will be merged with the data
   * object before being returned.
   *
   * @returns An instance of the defined data object.
   */
  public create(additionalProperties: Partial<T> = {}): T {
    return tap(this.createObject(additionalProperties), () => this.resetCallbacks());
  }

  /**
   * Create many instances of teh data object defined in this factory.
   *
   * @param amount The amount of data objects to return.
   *
   * @returns An array of the defined data objects.
   */
  public createMany(amount: number, additionalProperties: Partial<T> = {}): Array<T> {
    return tap(
      range(0, amount).reduce<Array<T>>((acc) => [...acc, this.createObject(additionalProperties)], []),
      () => this.resetCallbacks()
    );
  }

  /**
   * Paginates generated data of a specified data object according to Laravels
   * pagination rules.
   *
   * @param amount The total amount of data objects to return
   * @param page The specific page requested
   * @param perPage How many objects should be returned per page
   * @param baseUrl A base URL that is used to generate URL objects for cursors
   * @param additionalProperties Anything else to add into the generated data object
   *
   * @returns Paginator<T> A paginated representation of the data object
   */
  public createManyPaginated(
    amount: number,
    page: number,
    perPage: number,
    baseUrl: URL,
    additionalProperties: Partial<T> = {}
  ): Paginator<T> {
    const from = amount > 0 ? (page - 1) * perPage + 1 : null;
    const to = amount > 0 && from ? from + amount - 1 : null;
    const lastPage = Math.max(Math.ceil(amount / perPage), 1);
    const nextPage = page < lastPage ? page + 1 : null;
    const previousPage = page > 1 ? page - 1 : null;

    const originalUrl = new URL(baseUrl);

    baseUrl.searchParams.set('page', '1');
    const firstPageUrl = baseUrl.toString();

    baseUrl.searchParams.set('page', lastPage.toString());
    const lastPageUrl = baseUrl.toString();

    let nextPageUrl = null;
    if (nextPage) {
      baseUrl.searchParams.set('page', nextPage.toString());
      nextPageUrl = baseUrl.toString();
    }

    let previousPageUrl = null;
    if (previousPage) {
      baseUrl.searchParams.set('page', previousPage.toString());
      previousPageUrl = baseUrl.toString();
    }

    return {
      data: this.createMany(perPage, additionalProperties),
      meta: {
        current_page: page,
        first_page_url: firstPageUrl,
        from: from,
        last_page: lastPage,
        last_page_url: lastPageUrl,
        next_page_url: nextPageUrl,
        path: originalUrl.toString(),
        per_page: perPage,
        prev_page_url: previousPageUrl,
        to: to,
        total: amount,
      },
      links: [
        {
          url: firstPageUrl,
          label: 'Previous',
          active: false,
        },
        {
          url: firstPageUrl,
          label: '1',
          active: true,
        },
        {
          url: lastPageUrl,
          label: 'Next',
          active: false,
        },
      ],
    };
  }

  private createObject(additionalProperties: Partial<T>) {
    return this.mergeProperties(this.applyCallbacks(), additionalProperties);
  }

  private applyCallbacks(): T {
    return this.afterCreateCallbacks.reduce((acc, curr) => curr(acc), this.definition());
  }

  private mergeProperties(obj: T, properties: Partial<T>): T {
    return {
      ...obj,
      ...properties,
    };
  }

  private resetCallbacks() {
    this.afterCreateCallbacks = [];
  }
}
