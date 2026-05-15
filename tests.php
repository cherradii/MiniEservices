<div class="form-group">

    <label>Password</label>

    <div class="input-group">

        <input
                type="text"
                name="password"
                id="password"
                class="form-control"
                value="<?= rand(100000,999999); ?>"
                readonly
        >

        <span class="input-group-btn">
            <button
                    type="button"
                    class="btn btn-warning"
                    onclick="generatePassword()"
            >
                Régénérer
            </button>
        </span>

    </div>

</div>

