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
